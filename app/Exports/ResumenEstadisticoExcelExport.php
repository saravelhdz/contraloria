<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResumenEstadisticoExcelExport implements FromCollection, WithHeadings
{
    protected $resumenCompleto;

    public function __construct($resumenCompleto)
    {
        $this->resumenCompleto = $resumenCompleto;
    }

    public function collection()
    {
        return collect($this->resumenCompleto)->map(function ($item) {
            return [
                'region' => $item->region,
                'total_sistema_normativo_indigena' => $item->total_sistema_normativo_indigena,
                'total_sistema_partidos_politicos' => $item->total_sistema_partidos_politicos,
                'total_municipios' => $item->total_municipios,
                'total_promocion_difusion' => $item->total_promocion_difusion,
                'municipios_acreditados' => $item->municipios_acreditados,
                'hombres_acreditados' => $item->hombres_acreditados,
                'mujeres_acreditados' => $item->mujeres_acreditados,
                'total_acreditados' => $item->total_acreditados,
                'municipios_capacitados' => $item->municipios_capacitados,
                'hombres_capacitados' => $item->hombres_capacitados,
                'mujeres_capacitados' => $item->mujeres_capacitados,
                'total_capacitados' => $item->total_capacitados,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Región',
            'Total Sistema Normativo Indígena',
            'Total Sistema Partidos Políticos',
            'Total Municipios',
            'Total Promoción Difusión',
            'Municipios Acreditados',
            'Hombres Acreditados',
            'Mujeres Acreditados',
            'Total Acreditados',
            'Municipios Capacitados',
            'Hombres Capacitados',
            'Mujeres Capacitados',
            'Total Capacitados',
        ];
    }
}