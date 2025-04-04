<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatalogoLocalidades;
use App\Models\CatalogoRegion;

class LocalidadController extends Controller
{
    public function index(Request $request)
        {
        $regiones = CatalogoRegion::all();
        $localidades = [];

        if ($request->has('municipioID')) {
            $localidades = CatalogoLocalidades::where('id_municipio_fk', $request->municipioID)->get();
        }

        return view('sistema.localidad', compact('localidades', 'regiones'));
    }

    // Agregar nueva localidad a la BD
    public function store(Request $request)
    {
        if (!auth()->user()->can('crear localidad')) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $validatedData = $request->validate([
            'municipio' => 'required|exists:catalogo_municipio,ID',
            'ambito' => 'required|string|min:1|max:1',
            'nombre_localidad' => 'required|string|min:1|max:255',
        ]);

        CatalogoLocalidades::create([
            'id_municipio_fk' => $validatedData['municipio'],
            'localidad_nombre' => $validatedData['nombre_localidad'],
            'ambito' => $validatedData['ambito'],
        ]);

        return redirect()->route('localidades.index')->with('success', 'Localidad guardada correctamente');
    }

    // Actualizar localidad
    public function update(Request $request, $id)
    {
        $localidad = CatalogoLocalidades::findOrFail($id);
        $localidad->update([
            'localidad_nombre' => $request->localidad_nombre
        ]);

        return redirect()->route('localidades.index')->with('success', 'Localidad actualizada correctamente');
    }

    // Eliminar localidad
    public function destroy($id)
    {
        $localidad = CatalogoLocalidades::findOrFail($id);
        $localidad->delete();

        return redirect()->route('localidades.index')->with('success', 'Localidad eliminada correctamente');
    }
}
