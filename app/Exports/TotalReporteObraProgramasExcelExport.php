<?php

namespace App\Exports;

use App\Models\ReportesPrograma;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class TotalReporteObraProgramasExcelExport implements FromCollection, WithHeadings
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
                $item->num_municipios,
                $item->total_acreditados,
                $item->comites_con_reporte,
                $item->trim1_total,
                $item->trim1_porcentaje,
                $item->trim2_total,
                $item->trim2_porcentaje,
                $item->trim3_total,
                $item->trim3_porcentaje,
                $item->trim4_total,
                $item->trim4_porcentaje,
                $item->total_reportes_obra,
                $item->total_reportes_programas,
                $item->total_reportes,
                $item->municipios_faltantes,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'REGIÓN',
            'MUNICIPIOS',
            'NUM_MUNICIPIOS_ACREDITADOS',
            'COMITES_REPORTES',
            '1ER_TRIM',
            '1ER_PORCENTAJE',
            '2DO_TRIM',
            '2DO_PORCENTAJE',
            '3ER_TRIM',
            '3ER_PORCENTAJE',
            '4TO_TRIM',
            '4TO_PORCENTAJE',
            'NUM_REPORTES_RECIBIDOS',
            'NUM_PROGRAMAS_SOCIALES',
            'NUM_REPORTES_OBRAS',
            'MUNICIPIOS_PENDIENTES'
        ];
    }
}
