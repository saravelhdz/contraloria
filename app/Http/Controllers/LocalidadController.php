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
