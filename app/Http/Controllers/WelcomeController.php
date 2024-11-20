<?php

namespace App\Http\Controllers;

use App\Models\AcreditacionComite;
use App\Models\CatalogoBuzon;
use App\Models\ComentariosBuzon;
use App\Models\IntegrantesComite;
use App\Models\ReportesObra;
use App\Models\ReportesPrograma;
use Illuminate\Http\Request;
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
        $threshold = Carbon::now()->subDay(); // Solo visitas de las últimas 24 horas

        // Verificar si el usuario autenticado ha visitado en las últimas 24 horas
        if ($user) {
            $recentVisit = DB::table('visitas')
                ->where('user_id', $user->id)
                ->where('visited_at', '>=', $threshold)
                ->exists();

            if (!$recentVisit) {
                DB::table('visitas')->insert([
                    'user_id' => $user->id,
                    'visited_at' => Carbon::now(),
                    'ip_address' => $networkSegment,
                ]);
            }
        } else {
            // Para visitantes no registrados, verifica por segmento de red IPv4
            $recentVisit = DB::table('visitas')
                ->where('ip_address', $networkSegment)
                ->where('visited_at', '>=', $threshold)
                ->exists();

            if (!$recentVisit) {
                DB::table('visitas')->insert([
                    'ip_address' => $networkSegment,
                    'visited_at' => Carbon::now(),
                ]);
            }
        }

        // Obtener el conteo total de visitas únicas
        $uniqueVisitsCount = DB::table('visitas')
            ->where('visited_at', '>=', $threshold)
            ->count();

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
        $comitesCapacitados = $this->getComitesCount($currentYear, 6);
        $totalIntegrantes = $this->getTotalIntegrantes($currentYear);
        $totalBuzones = CatalogoBuzon::count();
        $totalReportes = $this->getTotalReportes($currentYear);

        $municipiosAcreditados = $this->getMunicipiosAcreditados($currentYear);
        $avance = $this->calculateTrimestralAdvance($municipiosAcreditados, count($municipiosAcreditados));
        $solicitudesPorMesAno = $this->getSolicitudesPorMesAno();

        return view('dashboard', compact('comitesCapacitados', 'totalIntegrantes', 'totalBuzones', 'totalReportes', 'avance', 'solicitudesPorMesAno'));
    }

    private function dashboardCM($currentYear)
    {
        $comitesAcreditados = $this->getComitesCount($currentYear, 4);
        $comitesCapacitados = $this->getComitesCount($currentYear, 6);
        $ultimosMovimientos = $this->getUltimosMovimientos($currentYear);
        $totalIntegrantes = $this->getTotalIntegrantes($currentYear);
        $comitesPromocion = $this->getComitesPromocion($currentYear);
        $conteoMensual = $this->getConteoMensual($currentYear);

        return view('dashboard', compact('comitesAcreditados', 'comitesCapacitados', 'totalIntegrantes', 'comitesPromocion', 'ultimosMovimientos', 'conteoMensual'));
    }

    private function dashboardAC()
    {
        $solicitudesPorMesAno = $this->getSolicitudesPorMesAno();
        $totalBuzones = CatalogoBuzon::count();
        $comentariosBuzones = ComentariosBuzon::count();

        return view('dashboard', compact('solicitudesPorMesAno', 'totalBuzones', 'comentariosBuzones'));
    }

    private function dashboardSPS($currentYear)
    {
        $comitesAcreditados = $this->getComitesCount($currentYear, self::STATUS_ACCREDITED);
        $totalReportes = $this->getTotalReportes($currentYear);
        $tabla = $this->getTablaReportesGeneralSPS($currentYear);
        $totalObra= ReportesObra::whereYear('fecha_recibido', $currentYear)->count();
        $totalProgramas= ReportesPrograma::whereYear('fecha_recibido', $currentYear)->count();

        $municipiosAcreditados = $this->getMunicipiosAcreditados($currentYear);
        $avance = $this->calculateTrimestralAdvance($municipiosAcreditados, count($municipiosAcreditados));

        return view('dashboard', compact('comitesAcreditados', 'totalReportes', 'tabla', 'avance', 'totalObra', 'totalProgramas'));
    }

    private function calculateTrimestralAdvance($municipiosAcreditados, $totalMunicipiosAcreditados)
    {
        $reportesPorTrimestre = DB::table('view_reportesGeneral_SPS')
            ->whereIn('municipio', $municipiosAcreditados)
            ->select(
                DB::raw('SUM(programas_1er_trim > 0 OR obras_1er_trim > 0) as trimestre_1'),
                DB::raw('SUM(programas_2do_trim > 0 OR obras_2do_trim > 0) as trimestre_2'),
                DB::raw('SUM(programas_3er_trim > 0 OR obras_3er_trim > 0) as trimestre_3'),
                DB::raw('SUM(programas_4to_trim > 0 OR obras_4to_trim > 0) as trimestre_4')
            )
            ->first();

            return [
                'trimestre_1' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_1 / $totalMunicipiosAcreditados) * 100 : 0,
                'trimestre_2' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_2 / $totalMunicipiosAcreditados) * 100 : 0,
                'trimestre_3' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_3 / $totalMunicipiosAcreditados) * 100 : 0,
                'trimestre_4' => $totalMunicipiosAcreditados > 0 ? ($reportesPorTrimestre->trimestre_4 / $totalMunicipiosAcreditados) * 100 : 0,
            ];
            
    }

    private function getSolicitudesPorMesAno()
    {
        return DB::table('comentarios_buzones')
            ->select(DB::raw('YEAR(created_at) as year'), DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(id_comentario_buzon) as total_solicitudes'))
            ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'))
            ->get();
    }

    private function getComitesCount($currentYear, $status)
    {
        return AcreditacionComite::whereIn('estatus', (array) $status)
            ->where('ejercicio', $currentYear)
            ->count();
    }

    private function getTotalIntegrantes($currentYear)
    {
        return IntegrantesComite::whereIn(
            'id_acreditacion_comite_fk',
            AcreditacionComite::whereIn('estatus', self::STATUS_ACCREDITED)
                ->where('ejercicio', $currentYear)
                ->pluck('id_acreditacion')
        )->count();
    }

    private function getTotalReportes($currentYear)
    {
        return ReportesObra::whereYear('fecha_recibido', $currentYear)->count()
            + ReportesPrograma::whereYear('fecha_recibido', $currentYear)->count();
    }

    private function getMunicipiosAcreditados($currentYear)
    {
        return DB::table('acreditacion_comites')
            ->whereIn('estatus', self::STATUS_ACCREDITED)
            ->where('ejercicio', $currentYear)
            ->pluck('id_catalogo_municipio_fk')
            ->toArray();
    }

    private function getUltimosMovimientos($currentYear)
    {
        return AcreditacionComite::whereIn('estatus', self::STATUS_ACCREDITED)
            ->where('ejercicio', $currentYear)
            ->orderBy('updated_at', 'desc')
            ->limit(6)
            ->get();
    }

    private function getComitesPromocion($currentYear)
    {
        return AcreditacionComite::where('promocion_difusion', 'SI')
            ->where('ejercicio', $currentYear)
            ->count();
    }

    private function getConteoMensual($currentYear)
    {
        return DB::table('conteo_mensual')
            ->select('mes', DB::raw('SUM(total_comites) as total_comites'), DB::raw('SUM(total_integrantes) as total_integrantes'))
            ->where('ejercicio', $currentYear)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();
    }

    private function getTablaReportesGeneralSPS($currentYear)
    {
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
    }
}
