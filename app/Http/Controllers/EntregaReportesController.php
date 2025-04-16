<?php

namespace App\Http\Controllers;

use App\Models\AcreditacionComite;
use App\Models\CatalogoEnte;
use App\Models\CatalogoLocalidades;
use App\Models\CatalogoObra;
use App\Models\CatalogoRegion;
use App\Models\CatalogoTipoObra;
use App\Models\ReportesObra;
use App\Models\ReportesPrograma;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TotalReporteObraProgramasExcelExport;
use App\Exports\CostoVigilaciaRegionExcelExport;
use App\Exports\SubTotalProgramasObrasExcelExport;
use App\Exports\TrimestreProgramasObrasExcelExport;
use App\Exports\DirectorioMunicipiosAcreditadosExcelExport;


class EntregaReportesController extends Controller
{
    public function indexObra(Request $request)
    {
        $añoActual = Carbon::now()->year;
        $añoSeleccionado = $request->input('año', $añoActual);

        $regiones = CatalogoRegion::all();
        $tiposObra = CatalogoTipoObra::all();

        $observaciones = Config::get('observaciones.observaciones_relevantes');

        $reportes = ReportesObra::whereYear('fecha_captura', $añoSeleccionado)
            ->with([
                'localidad.municipio.distrito.region',
                'obra' => function ($query) {
                    $query->with('tipoObra', 'localidad');
                },
                'enlace',
            ])
            ->orderBy('trimestre', 'asc')
            ->get();

        $agrupados = [];

        foreach ($reportes as $reporte) {
            $localidad = $reporte->obra ? $reporte->obra->localidad : $reporte->localidad;
            $idLocalidad = $localidad->id_localidad ?? null;

            if (!$idLocalidad) {
                continue;
            }

            if (!isset($agrupados[$idLocalidad])) {
                $agrupados[$idLocalidad] = [
                    'localidad' => $localidad,
                    'trimestres' => [],
                ];
            }

            $agrupados[$idLocalidad]['trimestres'][] = [
                'trimestre' => $reporte->trimestre,
                'reporte' => $reporte,
                'obra' => $reporte->obra,
            ];
        }
        return view('SeguimientoProgramas.reportes_obras', compact('regiones', 'tiposObra', 'agrupados', 'añoSeleccionado', 'observaciones'));
    }

    public function store(Request $request)
    {
        // Validación de los datos de entrada
        $validatedData = $request->validate([
            'obra' => 'nullable',
            'id_localidad_fk' => 'nullable',
            'fecha_recibido' => 'required|date',
            'trimestre' => 'required|in:1,2,3,4',
            'gastos' => 'nullable|numeric',
            'estatus' => 'nullable|string|in:No iniciada,En proceso,Terminada,Cancelada,Suspendida,Otro',
            'forma_recepcion' => 'required|string|in:Recibido en archivo digital,Recibido los originales y anexos',
            'detalles_recepcion' => 'nullable|string|max:160',
            'observaciones_relevantes' => 'nullable|string|max:160',
            'tratamiento_observaciones' => 'nullable|string|max:160',
            'archivo_reporte' => 'file|max:50000|mimes:pdf',
        ]);

        if ($validatedData['obra'] === 'null') {
            $validatedData['obra'] = null;
        }

        //Si obra tiene un valor, obtener la obra y sus gastos acumulados
        if (!empty($validatedData['obra'])) {
            $obra = CatalogoObra::findOrFail($validatedData['obra']);
            $gastosAcumulados = ReportesObra::where('id_obra_fk', $validatedData['obra'])->sum('gastos');
            $montoRestante = $obra->monto_obra - $gastosAcumulados;
            //dd('hola');

            //Validar que los gastos ingresados no excedan el monto restante
            if (!empty($validatedData['gastos']) && $validatedData['gastos'] > $montoRestante) {
                return redirect()
                    ->back()
                    ->withErrors(['gastos' => 'El monto de gastos no puede superar el monto total de la obra disponible.'])
                    ->withInput();
            }
        }

        $anioRecibido = Carbon::parse($validatedData['fecha_recibido'])->year;

        $query = ReportesObra::where('trimestre', $validatedData['trimestre'])->whereYear('fecha_recibido', $anioRecibido);

        if (!is_null($validatedData['obra'])) {
            $query->where('id_obra_fk', $validatedData['obra']);
        } else {
            $query->where('id_localidad_fk', $validatedData['id_localidad_fk']);
        }

        $reporteExistente = $query->exists();

        if ($reporteExistente) {
            return redirect()
                ->back()
                ->withErrors(['trimestre' => 'Ya existe un reporte para este trimestre en el año seleccionado.'])
                ->withInput();
        }

        // Crear el nuevo reporte de obra
        $reporte = new ReportesObra();
        $reporte->fecha_recibido = $validatedData['fecha_recibido'];
        $reporte->fecha_captura = Carbon::now();
        $reporte->gastos = $validatedData['gastos'] ?? null;
        $reporte->trimestre = $validatedData['trimestre'];
        $reporte->forma_recepcion = $validatedData['forma_recepcion'];
        $reporte->detalles_recepcion = $validatedData['detalles_recepcion'] ?? null;
        $reporte->observaciones_relevantes = $validatedData['observaciones_relevantes'] ?? null;
        $reporte->tratamiento_observaciones = $validatedData['tratamiento_observaciones'] ?? null;
        // Si la obra no es nula, buscar por id_obra_fk
        if (!is_null($validatedData['obra'])) {
            $reporte->id_obra_fk = $validatedData['obra'] ?? null;
        } else {
            // Si la obra es nula, buscar por id_localidad_fk
            $reporte->id_localidad_fk = $validatedData['id_localidad_fk'] ?? null;
        }
        $reporte->id_enlace_fk = auth()->id();

        // Guardar el archivo si se ha cargado uno
        if ($request->hasFile('archivo_reporte')) {
            $fecha = Carbon::parse($validatedData['fecha_recibido']);
            $year = $fecha->year;
            $path = "Reportes/{$year}/obra";
            $filePath = $request->file('archivo_reporte')->store($path, 'public');

            $reporte->archivo_reporte = $filePath;
        }
        //dd($reporte);

        $reporte->save();

        // Actualizar el estatus de la obra si se proporciona un nuevo estatus
        if (!empty($validatedData['estatus'])) {
            $obra = CatalogoObra::findOrFail($validatedData['obra']);
            $obra->estatus = $validatedData['estatus'];
            $obra->save();
        }

        // Redirigir con un mensaje de éxito
        return redirect()->route('entregaReportes.indexObra')->with('success', 'Reporte de obra guardado exitosamente.');
    }

    public function obtenerReporte($id)
    {
        $reporte = ReportesObra::with(['obra.localidad.municipio.distrito.region', 'enlace'])->findOrFail($id);

        return response()->json($reporte);
    }

    public function ObservacionesRelevantes(Request $request)
    {
        // Validar la solicitud
        $request->validate([
            'observaciones_relevantes' => 'required|string|max:255',
        ]);

        // Leer el archivo de configuración
        $path = config_path('observaciones.php');
        $config = include $path;

        // Agregar la nueva observación
        $newObservacion = $request->input('observaciones_relevantes');
        $config['observaciones_relevantes'][] = $newObservacion;

        // Guardar el archivo de configuración actualizado
        $content = "<?php\n\nreturn " . var_export($config, true) . ";\n";
        File::put($path, $content);

        return redirect()->back()->with('success', 'Observación agregada exitosamente.');
    }

    public function indexProgramas(Request $request)
    {
        $añoActual = Carbon::now()->year;
        $añoSeleccionado = $request->input('año', $añoActual); // Usar año actual si no se proporciona un año

        $programas = CatalogoEnte::where('tipo', '=', '3')->get();
        $regiones = CatalogoRegion::all();
        $observaciones = Config::get('observaciones.observaciones_relevantes');

        // Consultar reportes de programas según el año seleccionado
        /*  $reportes = ReportesPrograma::with(['programa', 'enlace'])
        ->whereYear('fecha_recibido', $añoSeleccionado)
        ->orderBy('trimestre')
        ->get()
        ->groupBy(function ($reporte) {
            return $reporte->id_programa_fk . '-' . Carbon::parse($reporte->fecha_recibido)->year;
        }); */
        $reportes = ReportesPrograma::with(['programa', 'enlace'])
            ->whereYear('fecha_recibido', $añoSeleccionado)
            ->orderBy('trimestre')
            ->get()
            ->groupBy(function ($reporte) {
                return $reporte->id_programa_fk . '-' . $reporte->id_localidad_fk . '-' . Carbon::parse($reporte->fecha_recibido)->year;
            });
        //dd($reportes);

        return view('SeguimientoProgramas.reportes_programas', compact('regiones', 'programas', 'reportes', 'añoSeleccionado', 'observaciones'));
    }

    /**
     * Almacena un nuevo reporte en la base de datos.
     */
    public function storeProgramas(Request $request)
    {
        $municipioId = request('id_municipio_fk');
        // Validación de los datos de entrada
        $validatedData = $request->validate([
            'id_localidad' => 'required|exists:catalogo_localidades,id_localidad',
            'id_programa_fk' => 'required|exists:catalogo_entes,id_catalogo_dependencias',
            'fecha_recibido' => 'required|date',
            'trimestre' => 'required|in:1,2,3,4',
            'forma_recepcion' => 'required|string|in:Recibido en archivo digital,Recibido los originales y anexos',
            'detalles_recepcion' => 'nullable|string|max:160',
            'observaciones_relevantes' => 'nullable|string|max:160',
            'tratamiento_observaciones' => 'nullable|string|max:160',
            'observaciones_programa' => 'nullable|string',
            'archivo_reporte' => 'nullable|file|mimes:pdf|max:10240',
            'tipo_apoyo' => 'required|string|in:EFECTIVO,TARJETA,VALES,ESPECIE,NINGUNO',
            'importe_entregado' => 'nullable|numeric',
            'beneficiarios_hombres' => 'nullable|numeric',
            'beneficiarios_mujeres' => 'nullable|numeric',
            'beneficiarios_ninos' => 'nullable|numeric',
            'beneficiarios_ninas' => 'nullable|numeric',
        ]);
        //dd($validatedData);

        // Obtener el usuario autenticado como enlace
        $validatedData['id_enlace_fk'] = auth()->id();

        // Obtener la fecha actual para `fecha_captura`
        $validatedData['fecha_captura'] = Carbon::now();

        // Obtener el año de la fecha de recibido
        $anioRecibido = Carbon::parse($validatedData['fecha_recibido'])->year;

        // Verificar si ya existe un reporte con el mismo trimestre y año para este programa
        $reporteExistente = ReportesPrograma::where('id_programa_fk', $validatedData['id_programa_fk'])->where('id_localidad_fk', $validatedData['id_localidad'])->where('trimestre', $validatedData['trimestre'])->whereYear('fecha_recibido', $anioRecibido)->exists();

        if ($reporteExistente) {
            return redirect()
                ->back()
                ->withErrors(['trimestre' => 'Ya existe un reporte para este programa en el mismo trimestre y año.'])
                ->withInput();
        }

        // Almacenar el archivo en el sistema de archivos
        if ($request->hasFile('archivo_reporte')) {
            $validatedData['archivo_reporte'] = $request->file('archivo_reporte')->store('Reportes/' . $anioRecibido . '/programas', 'public');
        }

        // Verificar que el municipio esté acreditado en el año correspondiente
        if (!AcreditacionComite::estaAcreditado($municipioId, $anioRecibido)) {
            return redirect()
                ->back()
                ->withErrors(['obra' => 'El municipio no está acreditado para el año seleccionado.'])
                ->withInput();
        }

        $validatedData['id_localidad_fk'] = $request->input('id_localidad');
        ReportesPrograma::create($validatedData);

        // Redirigir con mensaje de éxito
        return redirect()->route('reportes_programas.index')->with('success', 'Reporte de programa guardado exitosamente.');
    }

    /**
     * Muestra la información de un reporte específico en JSON.
     */
    public function showProgramas($id)
    {
        $reporte = ReportesPrograma::with(['localidad', 'programa', 'enlace'])->find($id);
        if (!$reporte) {
            return response()->json(['error' => 'Reporte no encontrado'], 404);
        }
        return response()->json($reporte);
    }

    public function indexinforme(Request $request)
    {
        $año = $request->input('año', date('Y'));
        $semana = $request->input('semana', 'Todo');

        // Si se selecciona una semana específica
        if ($semana !== 'Todo') {
            // Obtener el rango de fechas para esa semana
            $fechaInicio = Carbon::now()->setISODate($año, $semana)->startOfWeek();
            $fechaFin = Carbon::now()->setISODate($año, $semana)->endOfWeek();
        } else {
            // Todo el año
            $fechaInicio = Carbon::createFromDate($año)->startOfYear();
            $fechaFin = Carbon::createFromDate($año)->endOfYear();
        }

        // Llamar a tu función del modelo
        $reporteVistas = DB::table('view_reportesGeneral_SPS')
            ->select(
                'region',
                DB::raw('SUM(`programas_1er_trim`) as programas_1er_trim'),
                DB::raw('SUM(`programas_2do_trim`) as programas_2do_trim'),
                DB::raw('SUM(`programas_3er_trim`) as programas_3er_trim'),
                DB::raw('SUM(`programas_4to_trim`) as programas_4to_trim'),
                DB::raw('SUM(`total_programas`) as total_programas'),
                DB::raw('SUM(`obras_1er_trim`) as obras_1er_trim'),
                DB::raw('SUM(`obras_2do_trim`) as obras_2do_trim'),
                DB::raw('SUM(`obras_3er_trim`) as obras_3er_trim'),
                DB::raw('SUM(`obras_4to_trim`) as obras_4to_trim'),
                DB::raw('SUM(`total_obras`) as total_obras')
            )
            ->where('año', $año)
            ->groupBy('region')
            ->get();
        $reporteTotales = ReportesPrograma::obtenerReportePorTrimestre($fechaInicio, $fechaFin, $año);
        $montosPorRegion = ReportesObra::obtenerMontosPorRegion($fechaInicio, $fechaFin,$año);

        return view('SeguimientoProgramas.informes', [
            'reporteTotales' => $reporteTotales,
            'montosPorRegion' => $montosPorRegion,
            'reporteVistas' => $reporteVistas,
            'currentYear' => $año,
            'weekNumber' => $semana,
        ]);
    }

    public function exportarProgramasObras(Request $request)
    {
        $semana = $request->input('semana');
        $ejercicio = $request->input('ejercicio');
    
        if ($semana && $semana !== 'Todo') {
            $inicioSemana = Carbon::now()->setISODate($ejercicio, $semana)->startOfWeek();
            $finSemana = Carbon::now()->setISODate($ejercicio, $semana)->endOfWeek();
            $nombreArchivo = 'reporte_semana_' . $semana . '_ejercicio_' . $ejercicio . '.xlsx';
        } else {
            $inicioSemana = Carbon::create($ejercicio)->startOfYear();
            $finSemana = Carbon::create($ejercicio)->endOfYear();
            $nombreArchivo = 'reporte_completo_ejercicio_' . $ejercicio . '.xlsx';
        }
    
        return Excel::download(
            new TotalReporteObraProgramasExcelExport($inicioSemana, $finSemana, $ejercicio),
            $nombreArchivo
        );
    }

    public function exportarObrasTotalregion(Request $request)
    {
        $semana = $request->input('semana');
        $ejercicio = $request->input('ejercicio');

        if ($semana && $semana !== 'Todo') {
            $inicioSemana = Carbon::now()->setISODate($ejercicio, $semana)->startOfWeek();
            $finSemana = Carbon::now()->setISODate($ejercicio, $semana)->endOfWeek();
            $nombreArchivo = "reporte_semana_{$semana}_ejercicio_{$ejercicio}.xlsx";
        } else {
            $inicioSemana = Carbon::create($ejercicio)->startOfYear();
            $finSemana = Carbon::create($ejercicio)->endOfYear();
            $nombreArchivo = "reporte_total_obra_{$ejercicio}.xlsx";
        }

        return Excel::download(
            new CostoVigilaciaRegionExcelExport($inicioSemana, $finSemana, $ejercicio),
            $nombreArchivo
        );
    }

    public function exportarObrasProgramasTotalregion(Request $request)
    {
        $semana = $request->input('semana');
        $ejercicio = $request->input('ejercicio');

        if ($semana && $semana !== 'Todo') {
            $inicioSemana = Carbon::now()->setISODate($ejercicio, $semana)->startOfWeek();
            $finSemana = Carbon::now()->setISODate($ejercicio, $semana)->endOfWeek();
            $nombreArchivo = "reporte_semana_{$semana}_ejercicio_{$ejercicio}.xlsx";
        } else {
            $inicioSemana = Carbon::create($ejercicio)->startOfYear();
            $finSemana = Carbon::create($ejercicio)->endOfYear();
            $nombreArchivo = "reporte_programa_obra_total_{$ejercicio}.xlsx";
        }

        return Excel::download(
            new SubTotalProgramasObrasExcelExport($inicioSemana, $finSemana, $ejercicio),
            $nombreArchivo
        );
    }

    public function exportarTrimestral(Request $request)
    {
        $ejercicio = $request->input('ejercicio');

        $fechaInicio = Carbon::create($ejercicio)->startOfYear();
        $fechaFin = Carbon::create($ejercicio)->endOfYear();
        $nombreArchivo = "reporte_trimestral_programas_obras_{$ejercicio}.xlsx";

        return Excel::download(
            new TrimestreProgramasObrasExcelExport($fechaInicio, $fechaFin, $ejercicio),
            $nombreArchivo
        );
    }

    public function exportarMunicipiosCappacitadosDirectorio()
    {
        return Excel::download(new DirectorioMunicipiosAcreditadosExcelExport(), 'municipios_acreditados.xlsx');
    }

    
    public function destroyObra($id)
    {
        try {
            $reporte = ReportesObra::findOrFail($id); // Buscar el reporte por ID

            // Verificar si el reporte tiene un archivo asociado
            if ($reporte->archivo_reporte) {
            // Eliminar el archivo del almacenamiento, asumiendo que está en 'public'
                $filePath = 'public/' . $reporte->archivo_reporte;
                if (Storage::exists($filePath)) {
                    Storage::delete($filePath); // Eliminar archivo solo si existe
                }
            }

            // Eliminar el reporte de la base de datos
            $reporte->delete();

            return response()->json(['message' => 'Reporte y archivo eliminados correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al eliminar el reporte'], 500);
        }
    }


    public function destroyPrograma($id)
    {
        try {
            $reporte = ReportesPrograma::findOrFail($id); // Buscar el reporte por ID

            // Verificar si el reporte tiene un archivo asociado
            if ($reporte->archivo_reporte) {
                // Eliminar el archivo del almacenamiento, asumiendo que está en 'public'
                Storage::delete('public/' . $reporte->archivo_reporte);
            }

            // Eliminar el reporte de la base de datos
            $reporte->delete();

            return response()->json(['message' => 'Reporte y archivo eliminados correctamente'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al eliminar el reporte'], 500);
        }
    }

    public function validarMunicipio($id, Request $request)
    {
        // Obtener el año desde la petición o usar el año actual si no se envía
        $anio = $request->query('anio', date('Y'));

        // Buscar si el municipio está acreditado en el año actual
        $acreditado = AcreditacionComite::where('id_catalogo_municipio_fk', $id)
            ->where('ejercicio', $anio)
            ->where('estatus', 6) // Ajusta según cómo se guarda el estado
            ->exists();
        return response()->json(['acreditado' => $acreditado]);
    }

    public function updateObra(Request $request, $id)
    {
        $reporte = ReportesObra::findOrFail($id);

        $validated = $request->validate([
            'fecha_recibido' => 'required|date',
            'gastos' => 'nullable|numeric',
            'trimestre' => 'required|in:1,2,3,4',
            'observaciones_relevantes' => 'nullable|string|max:160',
            'tratamiento_observaciones' => 'nullable|string|max:160',
            'archivo_reporte' => 'nullable|file|max:50000|mimes:pdf',
        ]);
    
        if ($request->hasFile('archivo_reporte')) {
            // Borrar el archivo anterior si existe
            if ($reporte->archivo_reporte && Storage::disk('public')->exists($reporte->archivo_reporte)) {
                Storage::disk('public')->delete($reporte->archivo_reporte);
            }
    
            $fecha = Carbon::parse($validated['fecha_recibido']);
            $year = $fecha->year;
    
            $path = "Reportes/{$year}/obra";
            $filePath = $request->file('archivo_reporte')->store($path, 'public');
    
            $validated['archivo_reporte'] = $filePath;
        }
    
        $reporte->update($validated);

        return redirect()->back()->with('success', 'Reporte actualizado correctamente.');
    }

    public function updatePrograma(Request $request, $id)
    {
        $reporte = ReportesPrograma::findOrFail($id);

        $validated = $request->validate([
            'fecha_recibido' => 'required|date',
            'trimestre' => 'required|in:1,2,3,4',
            'observaciones_relevantes' => 'nullable|string|max:160',
            'tratamiento_observaciones' => 'nullable|string|max:160',
            'observaciones_programa' => 'nullable|string',
            'archivo_reporte' => 'nullable|file|mimes:pdf|max:10240',
            'tipo_apoyo' => 'required|string|in:EFECTIVO,TARJETA,VALES,ESPECIE,NINGUNO',
            'importe_entregado' => 'nullable|numeric',
            'beneficiarios_hombres' => 'nullable|numeric',
            'beneficiarios_mujeres' => 'nullable|numeric',
            'beneficiarios_ninos' => 'nullable|numeric',
            'beneficiarios_ninas' => 'nullable|numeric',
        ]);
    
        if ($request->hasFile('archivo_reporte')) {
            // Borrar el archivo anterior si existe
            if ($reporte->archivo_reporte && Storage::disk('public')->exists($reporte->archivo_reporte)) {
                Storage::disk('public')->delete($reporte->archivo_reporte);
            }
    
            $fecha = Carbon::parse($validated['fecha_recibido']);
            $year = $fecha->year;
    
            $path = "Reportes/{$year}/programas";
            $filePath = $request->file('archivo_reporte')->store($path, 'public');
    
            $validated['archivo_reporte'] = $filePath;
        }
    
        $reporte->update($validated);

        return redirect()->back()->with('success', 'Reporte actualizado correctamente.');
    }
}
