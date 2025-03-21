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
    
    // Verifica si se están enviando filtros
    $query = CatalogoLocalidades::with(['municipio.distrito.region']);

    if ($request->has('region_id')) {
        $query->whereHas('municipio.distrito.region', function ($q) use ($request) {
            $q->where('ID', $request->region_id);
        });
    }

    if ($request->has('distrito_id')) {
        $query->whereHas('municipio.distrito', function ($q) use ($request) {
            $q->where('ID', $request->distrito_id);
        });
    }

    if ($request->has('municipio_id')) {
        $query->whereHas('municipio', function ($q) use ($request) {
            $q->where('ID', $request->municipio_id);
        });
    }

    // Aplicar paginación para mejorar rendimiento
    $localidades = $query->paginate(500);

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
