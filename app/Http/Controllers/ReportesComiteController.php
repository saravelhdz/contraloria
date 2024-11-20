<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\GeneralExcelExport;
use App\Exports\ConteoMensualExcelExport;
use App\Exports\ConteoMensualGeneroExcelExport;
use App\Exports\ResumenEstadisticoExcelExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Cache;


class ReportesComiteController extends Controller
{
    /* public function index(Request $request)
    {
        $currentYear = now()->year;
        $selectedYear = $request->input('anio', $currentYear);

        $reporte = DB::table('vista_reporte_comites')->where('ejercicio', $selectedYear)->get();
        $regiones = DB::table('catalogo_region')->select('Nombre as region')->pluck('region')->toArray();
        $conteoMensual = DB::table('conteo_mensual')->where('ejercicio', $selectedYear)->get();
        $conteoMensualPorGenero = DB::table('conteo_mensual_por_genero')->where('ejercicio', $selectedYear)->get();
        $resumenPorRegion = DB::table('resumen_por_region')->where('ejercicio', $selectedYear)->get();

        $reporteCompleto = $this->completarReporte($reporte, $regiones);
        $totales = $this->calcularTotales($reporteCompleto);
        $conteoPorMes = $this->construirConteoPorMes($conteoMensual, $regiones);
        $conteoPorGenero = $this->construirConteoPorGenero($conteoMensualPorGenero, $regiones);
        $resumenCompleto = $this->completarResumenPorRegion($resumenPorRegion, $regiones);
        $totalesVerticales = $this->calcularTotalesVerticales($resumenCompleto);

        return view('CapacitacionMunicipios/reportesComite', [
            'reporte' => $reporteCompleto,
            'totales' => $totales,
            'conteoPorMes' => $conteoPorMes,
            'conteoPorGenero' => $conteoPorGenero,
            'resumenCompleto' => $resumenCompleto,
            'totalesVerticales' => $totalesVerticales,
            'selectedYear' => $selectedYear,
        ]);
    } */

    public function index(Request $request)
    {
        $currentYear = now()->year;
        $selectedYear = $request->input('anio', $currentYear);

        $cacheDuration = 60 * 60; // 1 hora en segundos

        $reporte = Cache::remember("vista_reporte_comites_{$selectedYear}", $cacheDuration, function () use ($selectedYear) {
            return DB::table('vista_reporte_comites')->where('ejercicio', $selectedYear)->get();
        });

        $regiones = Cache::remember('catalogo_region', $cacheDuration * 24, function () {
            return DB::table('catalogo_region')->select('Nombre as region')->pluck('region')->toArray();
        });

        $conteoMensual = Cache::remember("conteo_mensual_{$selectedYear}", $cacheDuration, function () use ($selectedYear) {
            return DB::table('conteo_mensual')->where('ejercicio', $selectedYear)->get();
        });

        $conteoMensualPorGenero = Cache::remember("conteo_mensual_por_genero_{$selectedYear}", $cacheDuration, function () use ($selectedYear) {
            return DB::table('conteo_mensual_por_genero')->where('ejercicio', $selectedYear)->get();
        });

        $resumenPorRegion = Cache::remember("resumen_por_region_{$selectedYear}", $cacheDuration, function () use ($selectedYear) {
            return DB::table('resumen_por_region')->where('ejercicio', $selectedYear)->get();
        });

        $reporteCompleto = $this->completarReporte($reporte, $regiones);
        $totales = $this->calcularTotales($reporteCompleto);
        $conteoPorMes = $this->construirConteoPorMes($conteoMensual, $regiones);
        $conteoPorGenero = $this->construirConteoPorGenero($conteoMensualPorGenero, $regiones);
        $resumenCompleto = $this->completarResumenPorRegion($resumenPorRegion, $regiones);
        $totalesVerticales = $this->calcularTotalesVerticales($resumenCompleto);

        return view('CapacitacionMunicipios/reportesComite', [
            'reporte' => $reporteCompleto,
            'totales' => $totales,
            'conteoPorMes' => $conteoPorMes,
            'conteoPorGenero' => $conteoPorGenero,
            'resumenCompleto' => $resumenCompleto,
            'totalesVerticales' => $totalesVerticales,
            'selectedYear' => $selectedYear,
        ]);
    }


    public function detalleMunicipios($tipo, $anio, Request $request)
    {
        try {
            $region = $request->query('region'); // Captura la región desde la solicitud

            $municipios = DB::table('acreditacion_comites as ac')
                ->join('catalogo_municipio as cm', 'ac.id_catalogo_municipio_fk', '=', 'cm.ID')
                ->join('catalogo_distrito as cd', 'cm.ID_distrito', '=', 'cd.ID')
                ->join('catalogo_region as cr', 'cd.ID_region', '=', 'cr.ID')
                ->where('ac.ejercicio', $anio)
                ->where('cr.Nombre', $region) // Filtra por región
                ->whereIn('ac.estatus', [4, 6])
                ->whereExists(function ($query) use ($tipo) {
                    if ($tipo === 'municipios_solo_mujeres') {
                        $query
                            ->from('integrantes_comites')
                            ->whereColumn('id_acreditacion_comite_fk', 'ac.id_acreditacion')
                            ->where('sexo', 'MUJER')
                            ->whereNotExists(function ($subquery) {
                                $subquery->from('integrantes_comites')->whereColumn('id_acreditacion_comite_fk', 'ac.id_acreditacion')->where('sexo', 'HOMBRE');
                            });
                    } elseif ($tipo === 'municipios_solo_hombres') {
                        $query
                            ->from('integrantes_comites')
                            ->whereColumn('id_acreditacion_comite_fk', 'ac.id_acreditacion')
                            ->where('sexo', 'HOMBRE')
                            ->whereNotExists(function ($subquery) {
                                $subquery->from('integrantes_comites')->whereColumn('id_acreditacion_comite_fk', 'ac.id_acreditacion')->where('sexo', 'MUJER');
                            });
                    } elseif ($tipo === 'municipios_con_al_menos_1_mujer') {
                        $query->from('integrantes_comites')->whereColumn('id_acreditacion_comite_fk', 'ac.id_acreditacion')->where('sexo', 'MUJER');
                    }
                })
                ->select('cm.Nombre as municipio', 'ac.folio_comite', 'cr.Nombre as region')
                ->get();

            return response()->json(['municipios' => $municipios]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => 'Hubo un problema al obtener los municipios.',
                    'message' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function detalleIntegrantes($anio, Request $request)
    {
        try {
            // Capturar el parámetro región
            $region = $request->query('region');

            // Consulta con filtro de región
            $integrantes = DB::table('acreditacion_comites as ac')
                ->join('catalogo_municipio as cm', 'ac.id_catalogo_municipio_fk', '=', 'cm.ID')
                ->join('catalogo_distrito as cd', 'cm.ID_distrito', '=', 'cd.ID')
                ->join('catalogo_region as cr', 'cd.ID_region', '=', 'cr.ID')
                ->join('integrantes_comites as ic', 'ac.id_acreditacion', '=', 'ic.id_acreditacion_comite_fk')
                ->where('ac.ejercicio', $anio)
                ->where('cr.Nombre', $region) // Filtrar por región
                ->whereIn('ac.estatus', [4, 6])
                ->select('cd.Nombre as distrito', 'cm.Nombre as municipio', 'ac.folio_comite', 'ic.nombre_completo as integrante', 'ic.celular as celular', 'ic.sexo as sexo', 'ic.lengua_indigena as lengua_indigena')
                ->get();

            return response()->json(['integrantes' => $integrantes]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => 'Hubo un problema al obtener los integrantes.',
                    'message' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    // Método para completar los datos de reporte faltantes con valores predeterminados
    private function completarReporte($reporte, $regiones)
    {
        return collect($regiones)->map(function ($region) use ($reporte) {
            return $reporte->firstWhere('region', $region) ??
                (object) [
                    'region' => $region,
                    'total_comites' => 0,
                    'total_integrantes' => 0,
                    'integrantes_hombre' => 0,
                    'integrantes_mujer' => 0,
                    'hablan_lengua_indigena' => 0,
                    'municipios_solo_mujeres' => 0,
                    'municipios_solo_hombres' => 0,
                    'municipios_con_al_menos_1_mujer' => 0,
                ];
        });
    }

    // Método para calcular totales de reporte
    private function calcularTotales($reporteCompleto)
    {
        return [
            'total_comites' => $reporteCompleto->sum('total_comites'),
            'total_integrantes' => $reporteCompleto->sum('total_integrantes'),
            'integrantes_hombre' => $reporteCompleto->sum('integrantes_hombre'),
            'integrantes_mujer' => $reporteCompleto->sum('integrantes_mujer'),
            'hablan_lengua_indigena' => $reporteCompleto->sum('hablan_lengua_indigena'),
            'municipios_solo_mujeres' => $reporteCompleto->sum('municipios_solo_mujeres'),
            'municipios_solo_hombres' => $reporteCompleto->sum('municipios_solo_hombres'),
            'municipios_con_al_menos_1_mujer' => $reporteCompleto->sum('municipios_con_al_menos_1_mujer'),
        ];
    }

    // Método para construir el conteo mensual
    private function construirConteoPorMes($conteoMensual, $regiones)
    {
        $conteoPorMes = collect($regiones)
            ->mapWithKeys(function ($region) {
                return [$region => array_fill(1, 12, ['total_comites' => 0, 'total_integrantes' => 0])];
            })
            ->toArray();

        foreach ($conteoMensual as $dato) {
            $region = $dato->region;
            $mes = $dato->mes;
            $conteoPorMes[$region][$mes] = [
                'total_comites' => $dato->total_comites,
                'total_integrantes' => $dato->total_integrantes,
            ];
        }

        return $conteoPorMes;
    }

    // Método para construir el conteo mensual por género
    private function construirConteoPorGenero($conteoMensualPorGenero, $regiones)
    {
        $conteoPorGenero = collect($regiones)
            ->mapWithKeys(function ($region) {
                return [$region => array_fill(1, 12, ['total_hombres' => 0, 'total_mujeres' => 0])];
            })
            ->toArray();

        foreach ($conteoMensualPorGenero as $dato) {
            $region = $dato->region;
            $mes = $dato->mes;
            $conteoPorGenero[$region][$mes] = [
                'total_hombres' => $dato->total_hombres,
                'total_mujeres' => $dato->total_mujeres,
            ];
        }

        return $conteoPorGenero;
    }

    // Método para completar resumen por región y calcular totales verticales
    private function completarResumenPorRegion($resumenPorRegion, $regiones)
    {
        return collect($regiones)->map(function ($region) use ($resumenPorRegion) {
            $resumen =
                $resumenPorRegion->firstWhere('region', $region) ??
                (object) [
                    'region' => $region,
                    'total_sistema_normativo_indigena' => 0,
                    'total_sistema_partidos_politicos' => 0,
                    'total_municipios' => 0,
                    'total_promocion_difusion' => 0,
                    'municipios_acreditados' => 0,
                    'hombres_acreditados' => 0,
                    'mujeres_acreditados' => 0,
                    'municipios_capacitados' => 0,
                    'hombres_capacitados' => 0,
                    'mujeres_capacitados' => 0,
                ];

            $resumen->total_acreditados = $resumen->hombres_acreditados + $resumen->mujeres_acreditados;
            $resumen->total_capacitados = $resumen->hombres_capacitados + $resumen->mujeres_capacitados;

            return $resumen;
        });
    }

    // Método para calcular totales verticales
    private function calcularTotalesVerticales($resumenCompleto)
    {
        return [
            'total_sistema_normativo_indigena' => $resumenCompleto->sum('total_sistema_normativo_indigena'),
            'total_sistema_partidos_politicos' => $resumenCompleto->sum('total_sistema_partidos_politicos'),
            'total_municipios' => $resumenCompleto->sum('total_municipios'),
            'total_promocion_difusion' => $resumenCompleto->sum('total_promocion_difusion'),
            'municipios_acreditados' => $resumenCompleto->sum('municipios_acreditados'),
            'hombres_acreditados' => $resumenCompleto->sum('hombres_acreditados'),
            'mujeres_acreditados' => $resumenCompleto->sum('mujeres_acreditados'),
            'municipios_capacitados' => $resumenCompleto->sum('municipios_capacitados'),
            'hombres_capacitados' => $resumenCompleto->sum('hombres_capacitados'),
            'mujeres_capacitados' => $resumenCompleto->sum('mujeres_capacitados'),
            'total_acreditados' => $resumenCompleto->sum('total_acreditados'),
            'total_capacitados' => $resumenCompleto->sum('total_capacitados'),
        ];
    }

    public function exportToExcel($reportType)
    {
        $currentYear = now()->year;
        $cacheDuration = 60 * 60; // 1 hora en segundos

        // Obtener regiones desde cache o base de datos
        $regiones = Cache::remember('catalogo_region', $cacheDuration * 24, function () {
            return DB::table('catalogo_region')->select('Nombre as region')->pluck('region')->toArray();
        });

        switch ($reportType) {
            case 'reporte_comites':
                // Cachear los datos de vista_reporte_comites
                $reporte = Cache::remember("vista_reporte_comites_{$currentYear}", $cacheDuration, function () use ($currentYear) {
                    return DB::table('vista_reporte_comites')->where('ejercicio', $currentYear)->get();
                });

                // Completar y procesar datos
                $reporteCompleto = $this->completarReporte($reporte, $regiones);
                $totales = $this->calcularTotales($reporteCompleto);

                // Exportar a Excel
                return Excel::download(new GeneralExcelExport([
                    'reporte' => $reporteCompleto,
                    'totales' => $totales,
                ]), 'reporte_comites.xlsx');

            case 'conteo_mensual':
                // Cachear los datos de conteo_mensual
                $conteoMensual = Cache::remember("conteo_mensual_{$currentYear}", $cacheDuration, function () use ($currentYear) {
                    return DB::table('conteo_mensual')->where('ejercicio', $currentYear)->get();
                });

                // Construir conteo por mes
                $conteoPorMes = $this->construirConteoPorMes($conteoMensual, $regiones);

                // Exportar a Excel
                return Excel::download(new ConteoMensualExcelExport($conteoPorMes), 'conteo_mensual.xlsx');

            case 'conteo_mensual_genero':
                // Cachear los datos de conteo_mensual_por_genero
                $conteoMensualPorGenero = Cache::remember("conteo_mensual_por_genero_{$currentYear}", $cacheDuration, function () use ($currentYear) {
                    return DB::table('conteo_mensual_por_genero')->where('ejercicio', $currentYear)->get();
                });

                // Construir conteo por género
                $conteoPorGenero = $this->construirConteoPorGenero($conteoMensualPorGenero, $regiones);

                // Exportar a Excel
                return Excel::download(new ConteoMensualGeneroExcelExport($conteoPorGenero), 'conteo_mensual_genero.xlsx');

            case 'resumen_estadistico':
                // Cachear los datos de resumen_por_region
                $resumenPorRegion = Cache::remember("resumen_por_region_{$currentYear}", $cacheDuration, function () use ($currentYear) {
                    return DB::table('resumen_por_region')->where('ejercicio', $currentYear)->get();
                });

                // Completar y calcular totales verticales
                $resumenCompleto = $this->completarResumenPorRegion($resumenPorRegion, $regiones);
                $totalesVerticales = $this->calcularTotalesVerticales($resumenCompleto);

                // Exportar a Excel
                return Excel::download(new ResumenEstadisticoExcelExport([
                    'resumenCompleto' => $resumenCompleto,
                    'totalesVerticales' => $totalesVerticales,
                ]), 'resumen_estadistico.xlsx');

            default:
                // Manejo de errores para tipo de reporte no válido
                return redirect()->back()->withErrors('Tipo de reporte no válido.');
        }
    }


    /* public function exportToExcel($reportType)
    {
        $currentYear = now()->year;

        // Obtener datos comunes
        $regiones = DB::table('catalogo_region')->select('Nombre as region')->pluck('region')->toArray();

        // Determinar datos según el tipo de reporte
        switch ($reportType) {
            case 'reporte_comites':
                $reporte = DB::table('vista_reporte_comites')->where('ejercicio', $currentYear)->get();
                $reporteCompleto = $this->completarReporte($reporte, $regiones);
                $totales = $this->calcularTotales($reporteCompleto);
                return Excel::download(
                    new GeneralExcelExport([
                        'reporte' => $reporteCompleto,
                        'totales' => $totales,
                    ]),
                    'reporte_comites.xlsx',
                );

            case 'conteo_mensual':
                $conteoMensual = DB::table('conteo_mensual')->where('ejercicio', $currentYear)->get();
                $conteoPorMes = $this->construirConteoPorMes($conteoMensual, $regiones);
                return Excel::download(new ConteoMensualExcelExport($conteoPorMes), 'conteo_mensual.xlsx');

            case 'conteo_mensual_genero':
                $conteoMensualPorGenero = DB::table('conteo_mensual_por_genero')->where('ejercicio', $currentYear)->get();
                $conteoPorGenero = $this->construirConteoPorGenero($conteoMensualPorGenero, $regiones);
                return Excel::download(new ConteoMensualGeneroExcelExport($conteoPorGenero), 'conteo_mensual_genero.xlsx');

            case 'resumen_estadistico':
                $resumenPorRegion = DB::table('resumen_por_region')->where('ejercicio', $currentYear)->get();
                $resumenCompleto = $this->completarResumenPorRegion($resumenPorRegion, $regiones);
                $totalesVerticales = $this->calcularTotalesVerticales($resumenCompleto);
                return Excel::download(
                    new ResumenEstadisticoExcelExport([
                        'resumenCompleto' => $resumenCompleto,
                        'totalesVerticales' => $totalesVerticales,
                    ]),
                    'resumen_estadistico.xlsx',
                );

            default:
                return redirect()->back()->withErrors('Tipo de reporte no válido.');
        }
    } */
}
