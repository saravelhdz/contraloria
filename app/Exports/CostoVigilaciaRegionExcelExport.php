<?php

namespace App\Exports;

use App\Models\ReportesObra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class CostoVigilaciaRegionExcelExport implements FromCollection, WithHeadings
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
    $montosPorRegion = ReportesObra::obtenerMontosPorRegion($this->fechaInicio, $this->fechaFin, $this->ejercicio);

    return collect($montosPorRegion)->map(function ($item) {
        return [
            $item->region_nombre,
            $item->total_monto,
        ];
    });
}

    public function headings(): array
    {
        return [
            'REGIÓN',
            'IMPORTE'
        ];
    }
}
