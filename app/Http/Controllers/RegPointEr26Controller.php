<?php

namespace App\Http\Controllers;

use App\Models\RegPointEr26;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegPointEr26Controller extends Controller
{
    public function index()
    {
        return view('reg_point_er_26.map');
    }

    public function geojson(): JsonResponse
    {
        $rows = DB::table('reg_point_er_26')
            ->select([
                'id',
                'usuario',
                'tipo',
                'ggtt',
                'ftc',
                'fotografia',
                'observaciones',
                'id_user',
                'X',
                'Y',
                'created_at',
                DB::raw('ST_AsGeoJSON(geom) as geom_json'),
            ])
            ->whereNotNull('geom')
            ->orderByDesc('id')
            ->get();

        $features = $rows->map(function ($row) {
            return [
                'type' => 'Feature',
                'geometry' => $row->geom_json ? json_decode($row->geom_json, true) : null,
                'properties' => [
                    'id' => $row->id,
                    'usuario' => $row->usuario,
                    'tipo' => $row->tipo,
                    'ggtt' => $row->ggtt,
                    'ftc' => $row->ftc,
                    'fotografia' => $row->fotografia,
                    'observaciones' => $row->observaciones,
                    'id_user' => $row->id_user,
                    'x' => $row->X,
                    'y' => $row->Y,
                    'created_at' => optional($row->created_at)?->toString(),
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
        $request->validate([
            'tipo' => 'required|string',
            'ggtt' => 'required|string',
            'ftc' => 'nullable|string|max:255',
            'fotografia' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'X' => 'required|numeric',
            'Y' => 'required|numeric',
        ]);

        $user = Auth::user();
        $fotografia = $this->persistFotografia($request->fotografia);

        DB::table('reg_point_er_26')->insert([
            'usuario' => $user->name,
            'id_user' => $user->id,
            'tipo' => $request->tipo,
            'ggtt' => $request->ggtt,
            'ftc' => $request->ftc,
            'fotografia' => $fotografia,
            'observaciones' => $request->observaciones,
            'X' => $request->X,
            'Y' => $request->Y,
            'geom' => DB::raw("ST_GeomFromText('POINT({$request->X} {$request->Y})', 4326)"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Datos registrados correctamente']);
    }

    public function storeApi(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'client_uuid' => ['nullable', 'uuid'],
            'tipo' => ['required', 'string'],
            'ggtt' => ['required', 'string'],
            'ftc' => ['nullable', 'string', 'max:255'],
            'fotografia' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'x' => ['required', 'numeric'],
            'y' => ['required', 'numeric'],
        ]);

        $user = $request->attributes->get('api_user');

        if (!$user) {
            return response()->json([
                'ok' => false,
                'message' => 'Usuario no autenticado.',
            ], 401);
        }

        $result = $this->storeApiPoint($user, $payload);

        return response()->json([
            'ok' => true,
            'message' => $result['created']
                ? 'Datos registrados correctamente.'
                : 'Registro ya sincronizado anteriormente.',
            'created' => $result['created'],
            'data' => $result['data'],
        ], $result['created'] ? 201 : 200);
    }

    public function bulkStoreApi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'records' => ['required', 'array', 'min:1'],
            'records.*.client_uuid' => ['nullable', 'uuid'],
            'records.*.tipo' => ['required', 'string'],
            'records.*.ggtt' => ['required', 'string'],
            'records.*.ftc' => ['nullable', 'string', 'max:255'],
            'records.*.fotografia' => ['nullable', 'string'],
            'records.*.observaciones' => ['nullable', 'string'],
            'records.*.x' => ['required', 'numeric'],
            'records.*.y' => ['required', 'numeric'],
        ]);

        $user = $request->attributes->get('api_user');

        if (!$user) {
            return response()->json([
                'ok' => false,
                'message' => 'Usuario no autenticado.',
            ], 401);
        }

        $results = [];
        $createdCount = 0;
        $existingCount = 0;

        foreach ($validated['records'] as $record) {
            $result = $this->storeApiPoint($user, $record);
            $results[] = [
                'client_uuid' => $record['client_uuid'] ?? null,
                'created' => $result['created'],
                'data' => $result['data'],
            ];

            if ($result['created']) {
                $createdCount++;
            } else {
                $existingCount++;
            }
        }

        return response()->json([
            'ok' => true,
            'message' => 'Sincronizacion procesada correctamente.',
            'summary' => [
                'received' => count($validated['records']),
                'created' => $createdCount,
                'already_synced' => $existingCount,
            ],
            'results' => $results,
        ]);
    }

    private function storeApiPoint(object $user, array $payload): array
    {
        $existing = null;

        if (!empty($payload['client_uuid'])) {
            $existing = DB::table('reg_point_er_26')
                ->select([
                    'id',
                    'client_uuid',
                    'usuario',
                    'id_user',
                    'tipo',
                    'ggtt',
                    'ftc',
                    'fotografia',
                    'observaciones',
                    'X',
                    'Y',
                ])
                ->where('client_uuid', $payload['client_uuid'])
                ->where('id_user', $user->id)
                ->first();
        }

        if ($existing) {
            return [
                'created' => false,
                'data' => [
                    'id' => $existing->id,
                    'client_uuid' => $existing->client_uuid,
                    'usuario' => $existing->usuario,
                    'id_user' => $existing->id_user,
                    'tipo' => $existing->tipo,
                    'ggtt' => $existing->ggtt,
                    'ftc' => $existing->ftc,
                    'fotografia' => $existing->fotografia,
                    'observaciones' => $existing->observaciones,
                    'x' => $existing->X,
                    'y' => $existing->Y,
                ],
            ];
        }

        $fotografia = $this->persistFotografia($payload['fotografia'] ?? null);

        $pointId = DB::table('reg_point_er_26')->insertGetId([
            'client_uuid' => $payload['client_uuid'] ?? null,
            'usuario' => $user->name,
            'id_user' => $user->id,
            'tipo' => $payload['tipo'],
            'ggtt' => $payload['ggtt'],
            'ftc' => $payload['ftc'] ?? null,
            'fotografia' => $fotografia,
            'observaciones' => $payload['observaciones'] ?? null,
            'X' => $payload['x'],
            'Y' => $payload['y'],
            'geom' => DB::raw("ST_GeomFromText('POINT({$payload['x']} {$payload['y']})', 4326)"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'created' => true,
            'data' => [
                'id' => $pointId,
                'client_uuid' => $payload['client_uuid'] ?? null,
                'usuario' => $user->name,
                'id_user' => $user->id,
                'tipo' => $payload['tipo'],
                'ggtt' => $payload['ggtt'],
                'ftc' => $payload['ftc'] ?? null,
                'fotografia' => $fotografia,
                'observaciones' => $payload['observaciones'] ?? null,
                'x' => $payload['x'],
                'y' => $payload['y'],
            ],
        ];
    }

    private function persistFotografia(?string $rawFotografia): ?string
    {
        if (!$rawFotografia) {
            return null;
        }

        if (filter_var($rawFotografia, FILTER_VALIDATE_URL) || Str::startsWith($rawFotografia, ['/storage/', 'storage/'])) {
            return $rawFotografia;
        }

        $mime = 'image/jpeg';
        $base64 = $rawFotografia;

        if (preg_match('/^data:(.*?);base64,(.*)$/', $rawFotografia, $matches)) {
            $mime = $matches[1] ?: $mime;
            $base64 = $matches[2];
        }

        $binary = base64_decode($base64, true);
        if ($binary === false) {
            return null;
        }

        $extension = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => 'jpg',
        };

        $path = 'reg_point_er_26/' . now()->format('Y/m') . '/' . Str::uuid() . '.' . $extension;
        Storage::disk('public')->put($path, $binary);

        return Storage::disk('public')->url($path);
    }
}
