<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CampamentoController extends Controller
{
    private function resolveTableByName(array $candidates): array
    {
        foreach ($candidates as $name) {
            $row = DB::selectOne(
                "SELECT table_schema, table_name
                 FROM information_schema.tables
                 WHERE table_type = 'BASE TABLE' AND table_name = ?
                 ORDER BY CASE WHEN table_schema = 'public' THEN 0 ELSE 1 END
                 LIMIT 1",
                [$name]
            );
            if ($row) {
                return [$row->table_schema, $row->table_name];
            }
        }

        abort(500, 'Tabla de campamentos no encontrada.');
    }

    private function resolveTable(): array
    {
        $preferred = env('CAMP_TABLE');
        if ($preferred) {
            return $this->resolveTableByName([$preferred]);
        }

        return $this->resolveTableByName(['camp_chapare', 'cam_chapare']);
    }

    private function qualify(string $schema, string $table): string
    {
        return "\"{$schema}\".\"{$table}\"";
    }

    public function index()
    {
        return view('campamentos.index');
    }

    public function optionsApi(Request $request)
    {
        $ftc = strtolower($request->query('ftc', 'chapare'));

        [$schema, $table] = match ($ftc) {
            'chapare' => $this->resolveTableByName(['camp_chapare', 'cam_chapare']),
            'yungas' => $this->resolveTableByName(['camp_ylpz']),
            default => abort(422, 'FTC no valido.'),
        };

        $qualified = $this->qualify($schema, $table);

        $items = DB::table(DB::raw($qualified))
            ->select('id', 'ggtt')
            ->whereNotNull('ggtt')
            ->where('ggtt', '<>', '')
            ->distinct()
            ->orderBy('ggtt')
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'label' => $row->ggtt,
                'value' => $row->ggtt,
            ])
            ->values();

        return response()->json([
            'ok' => true,
            'ftc' => $ftc,
            'items' => $items,
        ]);
    }

    public function geojson()
    {
        [$schema, $table] = $this->resolveTable();
        $qualified = $this->qualify($schema, $table);

        $srid = DB::table(DB::raw($qualified))
            ->selectRaw('ST_SRID(geom) as srid')
            ->whereNotNull('geom')
            ->value('srid');
        $srid = $srid ?: 4326;
        $geomExpr = $srid === 4326 ? 'geom' : 'ST_Transform(geom, 4326)';

        $rows = DB::table(DB::raw($qualified))
            ->select([
                'id',
                'ggtt',
                'ubica',
                'x',
                'y',
                'cuadros',
                'upe',
                'pol_bol',
                'udestro',
                'fecha',
                'activo',
                DB::raw("ST_AsGeoJSON({$geomExpr}) as geom_json"),
            ])
            ->whereNotNull('geom')
            ->orderBy('id')
            ->get();

        $features = $rows->map(function ($row) {
            return [
                'type' => 'Feature',
                'geometry' => $row->geom_json ? json_decode($row->geom_json, true) : null,
                'properties' => [
                    'id' => $row->id,
                    'ggtt' => $row->ggtt,
                    'ubica' => $row->ubica,
                    'x' => $row->x,
                    'y' => $row->y,
                    'cuadros' => $row->cuadros,
                    'upe' => $row->upe,
                    'pol_bol' => $row->pol_bol,
                    'udestro' => $row->udestro,
                    'fecha' => $row->fecha,
                    'activo' => $row->activo,
                ],
            ];
        })->values();

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'x' => ['required', 'numeric'],
            'y' => ['required', 'numeric'],
            'fecha' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
            'ggtt' => ['nullable', 'string', 'max:255'],
            'ubica' => ['nullable', 'string', 'max:255'],
            'cuadros' => ['nullable', 'string', 'max:255'],
            'upe' => ['nullable', 'string', 'max:255'],
            'pol_bol' => ['nullable', 'string', 'max:255'],
            'udestro' => ['nullable', 'string', 'max:255'],
        ]);

        $x = $data['x'];
        $y = $data['y'];

        [$schema, $table] = $this->resolveTable();
        $qualified = $this->qualify($schema, $table);

        $srid = DB::table(DB::raw($qualified))
            ->selectRaw('ST_SRID(geom) as srid')
            ->whereNotNull('geom')
            ->value('srid');
        $srid = $srid ?: 4326;
        $geomSql = $srid === 4326
            ? 'ST_SetSRID(ST_MakePoint(?, ?), 4326)'
            : "ST_Transform(ST_SetSRID(ST_MakePoint(?, ?), 4326), {$srid})";

        DB::insert(
            "WITH g AS (
                SELECT {$geomSql} AS geom
            ),
            next_id AS (
                SELECT COALESCE(MAX(id), 0) + 1 AS id FROM {$qualified}
            )
            INSERT INTO {$qualified} (id, geom, x, y, fecha, activo, ggtt, ubica, cuadros, upe, pol_bol, udestro)
            SELECT
                next_id.id,
                g.geom,
                ST_X(g.geom),
                ST_Y(g.geom),
                ?, ?, ?, ?, ?, ?, ?, ?
            FROM g, next_id",
            [
                $x,
                $y,
                $data['fecha'] ?? now()->toDateString(),
                array_key_exists('activo', $data) ? (bool) $data['activo'] : true,
                $data['ggtt'] ?? null,
                $data['ubica'] ?? null,
                $data['cuadros'] ?? null,
                $data['upe'] ?? null,
                $data['pol_bol'] ?? null,
                $data['udestro'] ?? null,
            ]
        );

        return response()->json(['status' => 'ok']);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'x' => ['required', 'numeric'],
            'y' => ['required', 'numeric'],
            'fecha' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
            'ggtt' => ['nullable', 'string', 'max:255'],
            'ubica' => ['nullable', 'string', 'max:255'],
            'cuadros' => ['nullable', 'string', 'max:255'],
            'upe' => ['nullable', 'string', 'max:255'],
            'pol_bol' => ['nullable', 'string', 'max:255'],
            'udestro' => ['nullable', 'string', 'max:255'],
        ]);

        $x = $data['x'];
        $y = $data['y'];

        [$schema, $table] = $this->resolveTable();
        $qualified = $this->qualify($schema, $table);

        $srid = DB::table(DB::raw($qualified))
            ->selectRaw('ST_SRID(geom) as srid')
            ->whereNotNull('geom')
            ->value('srid');
        $srid = $srid ?: 4326;
        $geomSql = $srid === 4326
            ? 'ST_SetSRID(ST_MakePoint(?, ?), 4326)'
            : "ST_Transform(ST_SetSRID(ST_MakePoint(?, ?), 4326), {$srid})";

        DB::update(
            "WITH g AS (
                SELECT {$geomSql} AS geom
            )
            UPDATE {$qualified}
            SET geom = g.geom,
                x = ST_X(g.geom),
                y = ST_Y(g.geom),
                fecha = ?,
                activo = ?,
                ggtt = ?,
                ubica = ?,
                cuadros = ?,
                upe = ?,
                pol_bol = ?,
                udestro = ?
            FROM g
            WHERE id = ?",
            [
                $x,
                $y,
                $data['fecha'] ?? now()->toDateString(),
                array_key_exists('activo', $data) ? (bool) $data['activo'] : true,
                $data['ggtt'] ?? null,
                $data['ubica'] ?? null,
                $data['cuadros'] ?? null,
                $data['upe'] ?? null,
                $data['pol_bol'] ?? null,
                $data['udestro'] ?? null,
                $id,
            ]
        );

        return response()->json(['status' => 'ok']);
    }

    public function toggle(int $id)
    {
        [$schema, $table] = $this->resolveTable();
        $qualified = $this->qualify($schema, $table);

        DB::update(
            "UPDATE {$qualified}
            SET activo = NOT COALESCE(activo, true)
            WHERE id = ?",
            [$id]
        );

        return response()->json(['status' => 'ok']);
    }
}
