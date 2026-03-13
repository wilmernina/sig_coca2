<?php

namespace App\Http\Controllers;

use App\Models\UbicacionMensura;
use Illuminate\Http\Request;

class UbicacionMensuraController extends Controller
{
    public function index()
    {
        $ubicaciones = UbicacionMensura::orderBy('unidad_ejecutora')->orderBy('tipo_zona')->orderBy('orden')->get();
        return view('mensuras.config_ubicaciones', compact('ubicaciones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'unidad_ejecutora' => 'required',
            'tipo_zona' => 'required',
            'provincia_federacion' => 'required',
            'municipio_area' => 'nullable',
        ]);

        UbicacionMensura::create($request->all());
        return redirect()->back()->with('success', 'Ubicación agregada correctamente.');
    }

    public function update(Request $request, $id)
    {
        $ubicacion = UbicacionMensura::findOrFail($id);
        $ubicacion->update($request->all());
        return redirect()->back()->with('success', 'Ubicación actualizada.');
    }

    public function destroy($id)
    {
        $ubicacion = UbicacionMensura::findOrFail($id);
        $ubicacion->delete();
        return redirect()->back()->with('success', 'Ubicación eliminada.');
    }
}
