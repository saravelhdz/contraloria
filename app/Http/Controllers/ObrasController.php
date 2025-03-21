<?php

namespace App\Http\Controllers;

use App\Models\CatalogoObra;
use App\Models\CatalogoTipoObra;
use App\Models\CatalogoMunicipio;
use App\Models\CatalogoDistrito;
use App\Models\CatalogoRegion;
use App\Models\ReportesObra;
use App\Models\CatalogoLocalidades;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteObrasExport;

class ObrasController extends Controller
{
    public function index()
    {
        $obras = CatalogoObra::with(['localidad.municipio.distrito.region'])->get();
        $regiones = CatalogoRegion::all();
        $tiposObra = CatalogoTipoObra::all();
        return view('sistema/obras', compact('obras', 'regiones', 'tiposObra'));
    }

    public function getDistritos($regionId)
    {
        $distritos = CatalogoDistrito::where('ID_region', $regionId)->get();
        return response()->json($distritos);
    }

    public function getMunicipios($distritoId)
    {
        $municipios = CatalogoMunicipio::where('ID_distrito', $distritoId)->get();
        return response()->json($municipios);
    }

    public function getLocalidades($municipioId)
    {
        $localidades = CatalogoLocalidades::where('id_municipio_fk', $municipioId)->get();
        return response()->json($localidades);
    }

    // Método para obtener las obras disponibles en un municipio específico (diferente de "Terminada")
    public function getObras($localidadId)
    {
        $obras = CatalogoObra::where('id_localidad_fk', $localidadId)
                    ->where('estatus', '!=', 'Terminada')
                    ->get(['id_catalogo_obras', 'nombre_obra', 'estatus']);

        return response()->json($obras);
    }

    public function getGastosObra($obraId)
{
    $obra = CatalogoObra::findOrFail($obraId);
    $gastosAcumulados = ReportesObra::where('id_obra_fk', $obraId)->sum('gastos');

    return response()->json([
        'monto_obra' => $obra->monto_obra,
        'gastos_acumulados' => $gastosAcumulados,
        'estatus_actual' => $obra->estatus, // Asegúrate de que 'estatus' sea la columna correcta en la tabla
    ]);
}

    public function store(Request $request)
    {

        //dd($request);
        // Validación de los datos del formulario
        $validatedData = $request->validate([
            'id_localidad' => 'required|exists:catalogo_localidades,id_localidad',
            'nombre_obra' => 'required|string',
            'monto_obra' => 'required|numeric|min:0',
            'estatus' => 'nullable|string|max:12',
            'fecha_inicio' => 'required|date',
            'fecha_termino' => 'required|date|after_or_equal:fecha_inicio',
            'id_tipoObra_fk' => 'required|exists:catalogo_tipo_obra,id_tipo_obra',
            'recurso_obra' => 'required|string',
            'porcentajes_recurso' => 'nullable|string|max:120'
        ]);
        

        if (in_array($validatedData['recurso_obra'], ['Mezcla de recursos', 'Ramo 33 (fondo lll)', 'Otro'])) {
            $validatedData['porcentajes_recurso'] = $request->input('porcentajes_recurso');
        } else {
            $validatedData['porcentajes_recurso'] = '100%';
        }
        $validatedData['nombre_obra'] = strtoupper($validatedData['nombre_obra']);
        $validatedData['id_localidad_fk'] = $request->input('id_localidad');

                CatalogoObra::create($validatedData);

        return redirect()->route('obras.index')->with('success', '¡Obra creada exitosamente!');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'id_localidad' => 'required|exists:catalogo_localidades,id_localidad',
            'nombre_obra' => 'required|string',
            'estatus' => 'nullable|string|max:12',
            'monto_obra' => ['required', 'regex:/^\d{1,13}(\.\d{1,2})?$/'],
            'fecha_inicio' => 'required|date',
            'fecha_termino' => 'required|date|after_or_equal:fecha_inicio',
            'id_tipoObra_fk' => 'required|exists:catalogo_tipo_obra,id_tipo_obra',
            'recurso_obra' => 'required|string',
            'porcentajes_recurso' => 'nullable|string|max:120'
        ]);

        if (in_array($validatedData['recurso_obra'], ['Mezcla de recursos', 'Ramo 33 (fondo lll)', 'Otro'])) {
            $validatedData['porcentajes_recurso'] = $request->input('porcentajes_recurso');
        } else {
            $validatedData['porcentajes_recurso'] = '100%';
        }

        $validatedData['nombre_obra'] = strtoupper($validatedData['nombre_obra']);
        $validatedData['id_localidad_fk'] = $request->input('id_localidad');
        $obra = CatalogoObra::findOrFail($id);
        $obra->update($validatedData);

        return redirect()->route('obras.index')->with('success', '¡Obra actualizada exitosamente!');
    }

    public function destroy($id)
    {
        $obra = CatalogoObra::findOrFail($id);
        $obra->delete();

        return response()->json(['success' => 'Obra eliminada exitosamente.']);
    }

    public function show($id)
    {
        $obra = CatalogoObra::with(['localidad.municipio.distrito.region'])->findOrFail($id);

        return response()->json($obra); // Asegúrate de devolver una respuesta JSON
    }

    public function agregarTipo(Request $request)
    {
        $validatedData = $request->validate([
            'tipo_obra' => 'required|string',
        ]);

        $validatedData['tipo_obra'] = strtoupper($validatedData['tipo_obra']);

        CatalogoTipoObra::create(['tipo_obra' => $validatedData['tipo_obra']]);

        return redirect()->route('obras.index')->with('success', '¡Tipo de obra creada exitosamente!');
    }

    public function exportObra($selectedYear)
{
    return Excel::download(new ReporteObrasExport($selectedYear), 'reportes_obras_' . $selectedYear . '.xlsx');
}
}
