<?php

namespace App\Exports;

use App\Models\ReportesPrograma;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class SubTotalProgramasObrasExcelExport implements FromCollection, WithHeadings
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
        $resultados = ReportesPrograma::obtenerReportePorTrimestre($this->fechaInicio, $this->fechaFin, $this->ejercicio);

        return collect($resultados)->map(function ($item) {
            return [
                $item->region,
                $item->total_reportes_programas,
                $item->total_reportes_obra,
                $item->total_reportes

            ];
        });
    }

    public function headings(): array
    {
        return [
            'REGIÓN',
            'NUM_PROGRAMAS_SOCIALES',
            'NUM_REPORTES_OBRAS',
            'TOTAL_GENERAL',

        ];
    }
}
