<?php

namespace App\Http\Controllers;

use App\Models\MensuraCoca;
use App\Models\UbicacionMensura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MensuraCocaController extends Controller
{
    public function yungas()
    {
        $mensuras = MensuraCoca::where('unidad_ejecutora', 'UDESY')->orderBy('fecha', 'desc')->get();
        
        $ubicaciones = UbicacionMensura::where('unidad_ejecutora', 'UDESY')
            ->where('activo', true)
            ->orderBy('orden')
            ->get()
            ->groupBy('tipo_zona');

        // Formatear agrupando por provincia para la vista
        $autorizadas = $ubicaciones->get('AUTORIZADA', collect())->groupBy('provincia_federacion');
        $no_autorizadas = $ubicaciones->get('NO AUTORIZADA', collect())->groupBy('provincia_federacion');

        return view('mensuras.yungas', compact('mensuras', 'autorizadas', 'no_autorizadas'));
    }

    public function tropico()
    {
        $mensuras = MensuraCoca::where('unidad_ejecutora', 'UDESTRO')->orderBy('fecha', 'desc')->get();
        
        $ubicaciones = UbicacionMensura::where('unidad_ejecutora', 'UDESTRO')
            ->where('activo', true)
            ->orderBy('orden')
            ->get()
            ->groupBy('tipo_zona');

        $autorizadas = $ubicaciones->get('AUTORIZADA', collect());
        $no_autorizadas = $ubicaciones->get('NO AUTORIZADA', collect());

        return view('mensuras.tropico', compact('mensuras', 'autorizadas', 'no_autorizadas'));
    }

    public function storeMassive(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'unidad_ejecutora' => 'required|in:UDESY,UDESTRO',
            'datos' => 'required|array',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->datos as $tipo_zona => $ubicaciones) {
                foreach ($ubicaciones as $ubicacion => $valor) {
                    if ($valor > 0) {
                        MensuraCoca::create([
                            'fecha' => $request->fecha,
                            'unidad_ejecutora' => $request->unidad_ejecutora,
                            'tipo_zona' => $tipo_zona,
                            'ubicacion_detalle' => $ubicacion,
                            'del_dia' => $valor,
                            'del_mes' => 0, 
                            'acumulado_anual' => 0, 
                        ]);
                    }
                }
            }
        });

        return redirect()->back()->with('success', 'Registros masivos guardados correctamente.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'del_dia' => 'required|numeric',
        ]);

        $mensura = MensuraCoca::findOrFail($id);
        $mensura->update($request->only(['fecha', 'del_dia']));

        return redirect()->back()->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        $mensura = MensuraCoca::findOrFail($id);
        $mensura->delete();
        return redirect()->back()->with('success', 'Registro eliminado.');
    }
}
