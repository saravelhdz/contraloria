<?php

namespace App\Exports;

use App\Models\ReportesPrograma;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TrimestreProgramasObrasExcelExport implements FromCollection, WithHeadings
{
    protected $fechaInicio;
    protected $fechaFin;
    protected $ejercicio;

    public function __construct($fechaInicio, $fechaFin, $ejercicio)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->ejercicio = $ejercicio;
    }

    public function collection()
    {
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
            ->where('año', $this->ejercicio)
            ->groupBy('region')
            ->get();

        return collect($reporteVistas)->map(function ($item) {
            return [
                $item->region,
                $item->programas_1er_trim,
                $item->programas_2do_trim,
                $item->programas_3er_trim,
                $item->programas_4to_trim,
                $item->total_programas,
                $item->obras_1er_trim,
                $item->obras_2do_trim,
                $item->obras_3er_trim,
                $item->obras_4to_trim,
                $item->total_obras 
            ];
        });
    }

    public function headings(): array
    {
        return [
            'REGIÓN',
            '1ER_TRIM_PROGRAMAS_SOCIALES',
            '2DO_TRIM_PROGRAMAS_SOCIALES',
            '3ER_TRIM_PROGRAMAS_SOCIALES',
            '4TO_TRIM_PROGRAMAS_SOCIALES',
            'TOTAL_PROGRAMAS_SOCIALES',
            '1ER_TRIM_OBRA',
            '2DO_TRIM_OBRA',
            '3ER_TRIM_OBRA',
            '4TO_TRIM_OBRA',
            'TOTAL_OBRAS'
        ];
    }
}
