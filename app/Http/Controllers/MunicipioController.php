<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatalogoMunicipio;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DirectorioMunicipioExport;

class MunicipioController extends Controller
{

    public function export()
    {
        return Excel::download(new DirectorioMunicipioExport, 'directorio_municipios.xlsx');
    }

    public function index()
    {
        $municipios = CatalogoMunicipio::with('distrito.region')->get();
        //dd($municipios);
        return view('sistema/municipios', compact('municipios'));
    }

    public function update(Request $request, $id)
    {
        $municipio = CatalogoMunicipio::findOrFail($id);
        $municipio->Folio = $request->input('folio');
        $municipio->nombre_presidente = $request->input('nombre_presidente');
        $municipio->telefono = $request->input('telefono');
        $municipio->correo = $request->input('correo');
        $municipio->save();

        return redirect()->route('municipios.index')->with('success', 'Municipio actualizado correctamente');
    }
}
