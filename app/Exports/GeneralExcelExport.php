<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GeneralExcelExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        // Organizar los datos en una colección para la exportación
        $reporteCollection = collect($this->data['reporte'])->map(function ($item) {
            return [
                'region' => $item->region,
                'total_comites' => $item->total_comites,
                'total_integrantes' => $item->total_integrantes,
                'integrantes_hombre' => $item->integrantes_hombre,
                'integrantes_mujer' => $item->integrantes_mujer,
                'hablan_lengua_indigena' => $item->hablan_lengua_indigena,
                'municipios_solo_mujeres' => $item->municipios_solo_mujeres,
                'municipios_solo_hombres' => $item->municipios_solo_hombres,
                'municipios_con_al_menos_1_mujer' => $item->municipios_con_al_menos_1_mujer,
            ];
        });

        return $reporteCollection;
    }

    public function headings(): array
    {
        return [
            'Región',
            'Total de Comités',
            'Total de Integrantes',
            'Integrantes Hombres',
            'Integrantes Mujeres',
            'Hablan lengua indígena',
            'Municipios con solo mujeres',
            'Municipios con solo hombres',
            'Municipios con al menos una mujer',
        ];
    }
}
