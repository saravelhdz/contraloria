<?php

namespace App\Http\Controllers;

use App\Models\AcreditacionComite;
use App\Models\CatalogoBuzon;
use App\Models\ComentariosBuzon;
use App\Models\IntegrantesComite;
use App\Models\ReportesObra;
use App\Models\ReportesPrograma;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WelcomeController extends Controller
{
    private const STATUS_ACCREDITED = [4, 6];

    public function index()
    {
        $user = Auth::user();
        $ipAddress = request()->ip();
        $networkSegment = $this->getIPv4NetworkSegment($ipAddress);
        $threshold = Carbon::now()->subYear(5); // Solo visitas de las últimas 24 horas

        // Verificar si el usuario autenticado ha visitado en las últimas 24 horas
        if ($user) {
            $recentVisit = DB::table('visitas')->where('user_id', $user->id)->where('visited_at', '>=', $threshold)->exists();

            if (!$recentVisit) {
                DB::table('visitas')->insert([
                    'user_id' => $user->id,
                    'visited_at' => Carbon::now(),
                    'ip_address' => $networkSegment,
                ]);
            }
        } else {
            // Para visitantes no registrados, verifica por segmento de red IPv4
            $recentVisit = DB::table('visitas')->where('ip_address', $networkSegment)->where('visited_at', '>=', $threshold)->exists();

            if (!$recentVisit) {
                DB::table('visitas')->insert([
                    'ip_address' => $networkSegment,
                    'visited_at' => Carbon::now(),
                ]);
            }
        }

        // Obtener el conteo total de visitas únicas
        $uniqueVisitsCount = DB::table('visitas')->where('visited_at', '>=', $threshold)->count();

        return view('micrositio.welcome', compact('uniqueVisitsCount'));
    }

    private function getIPv4NetworkSegment($ipAddress)
    {
        if (filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return implode('.', array_slice(explode('.', $ipAddress), 0, 3));
        }

        return null;
    }

    public function dashboard()
    {
        $currentYear = Carbon::now()->year;
        $departmentCode = Auth::user()->department_code;

        return match ($departmentCode) {
            'CM' => $this->dashboardCM($currentYear),
            'AC' => $this->dashboardAC(),
            'SPS' => $this->dashboardSPS($currentYear),
            default => Auth::user()->hasRole(['Superusuario', 'Director']) ? $this->dashboardDirector($currentYear) : abort(403),
        };
    }

    private function dashboardDirector($currentYear)
    {
        $comitesCapacitados = Cache::remember("comites_capacitados_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getComitesCount($currentYear, 6);
        });

        $totalIntegrantes = Cache::remember("total_integrantes_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getTotalIntegrantes($currentYear);
        });

        $totalBuzones = Cache::remember('total_buzones', 3600, function () {
            return CatalogoBuzon::count();
        });

        $totalReportes = Cache::remember("total_reportes_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getTotalReportes($currentYear);
        });

        $municipiosAcreditados = Cache::remember("municipios_acreditados_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getMunicipiosAcreditados($currentYear);
        });

        $avance = $this->calculateTrimestralAdvance($municipiosAcreditados, count($municipiosAcreditados));

        $solicitudesPorMesAno = Cache::remember('solicitudes_por_mes_ano', 3600, function () {
            return $this->getSolicitudesPorMesAno();
        });

        return view('dashboard', compact('comitesCapacitados', 'totalIntegrantes', 'totalBuzones', 'totalReportes', 'avance', 'solicitudesPorMesAno'));
    }

    private function dashboardCM($currentYear)
    {
        $comitesAcreditados = Cache::remember("comites_acreditados_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getComitesCount($currentYear, self::STATUS_ACCREDITED);
        });

        $comitesCapacitados = Cache::remember("comites_capacitados_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getComitesCount($currentYear, 6);
        });

        $ultimosmovimientos = Cache::remember("ultimos_movimientos_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getUltimosMovimientos($currentYear);
        });

        $totalIntegrantes = Cache::remember("total_integrantes_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getTotalIntegrantes($currentYear);
        });

        $conteoMensual = Cache::remember("conteo_mensual_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getConteoMensual($currentYear);
        });

        return view('dashboard', compact('comitesAcreditados', 'comitesCapacitados', 'totalIntegrantes', 'ultimosmovimientos', 'conteoMensual'));
    }

    private function dashboardAC()
    {
        $solicitudesPorMesAno = Cache::remember('solicitudes_por_mes_ano', 3600, function () {
            return $this->getSolicitudesPorMesAno();
        });

        $totalBuzones = Cache::remember('total_buzones', 3600, function () {
            return CatalogoBuzon::count();
        });

        $comentariosBuzones = Cache::remember('comentarios_buzones', 3600, function () {
            return ComentariosBuzon::count();
        });

        return view('dashboard', compact('solicitudesPorMesAno', 'totalBuzones', 'comentariosBuzones'));
    }

    private function dashboardSPS($currentYear)
    {
        $comitesAcreditados = Cache::remember("comites_acreditados_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getComitesCount($currentYear, self::STATUS_ACCREDITED);
        });

        $totalReportes = Cache::remember("total_reportes_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getTotalReportes($currentYear);
        });

        $tabla = Cache::remember("tabla_reportes_general_sps_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getTablaReportesGeneralSPS($currentYear);
        });

        $totalObra = Cache::remember("total_obra_{$currentYear}", 3600, function () use ($currentYear) {
            return ReportesObra::whereYear('fecha_recibido', $currentYear)->count();
        });

        $totalProgramas = Cache::remember("total_programas_{$currentYear}", 3600, function () use ($currentYear) {
            return ReportesPrograma::whereYear('fecha_recibido', $currentYear)->count();
        });

        $municipiosAcreditados = Cache::remember("municipios_acreditados_{$currentYear}", 3600, function () use ($currentYear) {
            return $this->getMunicipiosAcreditados($currentYear);
        });

        $avance = $this->calculateTrimestralAdvance($municipiosAcreditados, count($municipiosAcreditados));

        return view('dashboard', compact('comitesAcreditados', 'totalReportes', 'tabla', 'avance', 'totalObra', 'totalProgramas'));
    }

    private function calculateTrimestralAdvance($municipiosAcreditados, $totalMunicipiosAcreditados)
    {
        $reportesPorTrimestre = Cache::remember("reportes_por_trimestre_" . md5(json_encode($municipiosAcreditados)), 3600, function () use ($municipiosAcreditados) {
            return DB::table('view_reportesGeneral_SPS')
                ->whereIn('municipio', $municipiosAcreditados)
                ->select(DB::raw('
                    SUM(programas_1er_trim > 0 OR obras_1er_trim > 0) as trimestre_1,
                    SUM(programas_2do_trim > 0 OR obras_2do_trim > 0) as trimestre_2,
                    SUM(programas_3er_trim > 0 OR obras_3er_trim > 0) as trimestre_3,
                    SUM(programas_4to_trim > 0 OR obras_4to_trim > 0) as trimestre_4
                '))
                ->first();
        });

        return [
            'trimestre_1' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_1 / $totalMunicipiosAcreditados) * 100 : 0,
            'trimestre_2' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_2 / $totalMunicipiosAcreditados) * 100 : 0,
            'trimestre_3' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_3 / $totalMunicipiosAcreditados) * 100 : 0,
            'trimestre_4' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_4 / $totalMunicipiosAcreditados) * 100 : 0,
        ];
    }

    private function getSolicitudesPorMesAno()
    {
        return Cache::remember('solicitudes_por_mes_ano', 3600, function () {
            return DB::table('comentarios_buzones')
                ->select(DB::raw('YEAR(created_at) as year'), DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(id_comentario_buzon) as total_solicitudes'))
                ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'))
                ->get();
        });
    }

    private function getComitesCount($currentYear, $status)
    {
        return Cache::remember("comites_count_{$currentYear}_{$status}", 3600, function () use ($currentYear, $status) {
            return AcreditacionComite::whereIn('estatus', (array) $status)
                ->where('ejercicio', $currentYear)
                ->count();
        });
    }

    private function getTotalIntegrantes($currentYear)
    {
        return Cache::remember("total_integrantes_{$currentYear}", 3600, function () use ($currentYear) {
            return IntegrantesComite::whereIn('id_acreditacion_comite_fk', AcreditacionComite::whereIn('estatus', self::STATUS_ACCREDITED)
                ->where('ejercicio', $currentYear)
                ->pluck('id_acreditacion'))
                ->count();
        });
    }

    private function getTotalReportes($currentYear)
    {
        return Cache::remember("total_reportes_{$currentYear}", 3600, function () use ($currentYear) {
            return ReportesObra::whereYear('fecha_recibido', $currentYear)->count() + ReportesPrograma::whereYear('fecha_recibido', $currentYear)->count();
        });
    }

    private function getMunicipiosAcreditados($currentYear)
    {
        return Cache::remember("municipios_acreditados_{$currentYear}", 3600, function () use ($currentYear) {
            return DB::table('acreditacion_comites')
                ->whereIn('estatus', self::STATUS_ACCREDITED)
                ->where('ejercicio', $currentYear)
                ->pluck('id_catalogo_municipio_fk')
                ->toArray();
        });
    }

    private function getUltimosMovimientos($currentYear)
    {
        return Cache::remember("ultimos_movimientos_{$currentYear}", 3600, function () use ($currentYear) {
            return AcreditacionComite::whereIn('estatus', self::STATUS_ACCREDITED)
                ->where('ejercicio', $currentYear)
                ->orderBy('updated_at', 'desc')
                ->limit(6)
                ->get();
        });
    }

    private function getConteoMensual($currentYear)
    {
        return Cache::remember("conteo_mensual_{$currentYear}", 3600, function () use ($currentYear) {
            return DB::table('conteo_mensual')
                ->select('mes', DB::raw('SUM(total_comites) as total_comites'), DB::raw('SUM(total_integrantes) as total_integrantes'))
                ->where('ejercicio', $currentYear)
                ->groupBy('mes')
                ->orderBy('mes')
                ->get();
        });
    }

    private function getTablaReportesGeneralSPS($currentYear)
    {
        return Cache::remember("tabla_reportes_general_sps_{$currentYear}", 3600, function () use ($currentYear) {
            return DB::table('view_reportesGeneral_SPS')
                ->select(
                    'region',
                    DB::raw('SUM(programas_1er_trim) as programas_1er_trim'),
                    DB::raw('SUM(programas_2do_trim) as programas_2do_trim'),
                    DB::raw('SUM(programas_3er_trim) as programas_3er_trim'),
                    DB::raw('SUM(programas_4to_trim) as programas_4to_trim'),
                    DB::raw('SUM(obras_1er_trim) as obras_1er_trim'),
                    DB::raw('SUM(obras_2do_trim) as obras_2do_trim'),
                    DB::raw('SUM(obras_3er_trim) as obras_3er_trim'),
                    DB::raw('SUM(obras_4to_trim) as obras_4to_trim'),
                    DB::raw('SUM(total_programas) as total_programas'),
                    DB::raw('SUM(total_obras) as total_obras')
                )
                ->where('año', $currentYear)
                ->groupBy('region')
                ->get();
        });
    }
}
