<?php

namespace App\Exports;

use App\Models\CatalogoMunicipio;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DirectorioMunicipioExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return CatalogoMunicipio::with('distrito.region')->get();
    }

    public function headings(): array
    {
        return [
            'Folio',
            'Municipio',
            'Nombre',
            'Teléfono',
            'Directorio',
            'Correo',
            'Distrito',
            'Región'
        ];
    }
}
