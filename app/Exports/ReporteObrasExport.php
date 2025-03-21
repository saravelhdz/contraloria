<?php

namespace App\Exports;

use App\Models\ReportesObra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class ReporteObrasExport implements FromCollection, WithHeadings
{
    protected $selectedYear;

    public function __construct($selectedYear)
    {
        $this->selectedYear = $selectedYear;
    }

    public function collection()
    {
        return ReportesObra::with([
            'obra.localidad.municipio.distrito.region', 
            'obra.tipoObra', 
            'enlace'
        ])
        ->whereYear('fecha_recibido', $this->selectedYear)
        ->orderBy('trimestre')
        ->lazy() // Usa LazyCollection para optimizar la carga de datos
        ->map(function ($reporte) {
            return [
                'nombre_region' => $reporte->obra->localidad->municipio->distrito->region->nombre ?? null,
                'nombre_distrito' => $reporte->obra->localidad->municipio->distrito->nombre ?? null,
                'nombre_municipio' => $reporte->obra->localidad->municipio->nombre ?? null,
                'nombre_localidad' => $reporte->obra->localidad->nombre ?? null,
                'nombre_obra' => $reporte->obra->nombre_obra ?? 'SIN OBRAS REALIZADAS, DURANTE EL TRIMESTRE',
                'nombre_enlace' => $reporte->enlace->name ?? null,
                'fecha_recibido' => $reporte->fecha_recibido,
                'fecha_captura' => $reporte->fecha_captura,
                'gastos' => $reporte->gastos,
                'trimestre' => $reporte->trimestre,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Region',
            'Distrito',
            'Municipio',
            'Localidad',
            'Nombre_obra',
            'Enlace',
            'Fecha_recepcion',
            'Fecha_captura',
            'Gastos',
            'Trimestre'
        ];
    }
}
