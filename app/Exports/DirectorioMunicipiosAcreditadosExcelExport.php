<?php

namespace App\Exports;

use App\Models\AcreditacionComite;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DirectorioMunicipiosAcreditadosExcelExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        $currentYear = now()->year;

        $acreditaciones = AcreditacionComite::with('municipio')
            ->where('estatus', 6)
            ->where('ejercicio', $currentYear)
            ->get();

        return collect($acreditaciones->map(function ($acreditacion) {
            return [
                'Folio'              => $acreditacion->folio_comite,
                'Municipio'          => optional($acreditacion->municipio)->Nombre ?? '',
                'Nombre_Presidente'  => optional($acreditacion->municipio)->nombre_presidente ?? '',
                'Teléfono'           => optional($acreditacion->municipio)->telefono ?? '',
                'Correo'             => optional($acreditacion->municipio)->correo ?? '',
            ];
        }));
    }

    public function headings(): array
    {
        return [
            'Folio',
            'Municipio',
            'Nombre_Presidente',
            'Teléfono',
            'Correo'
        ];
    }
}
