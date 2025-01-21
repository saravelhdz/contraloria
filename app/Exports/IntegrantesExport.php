<?php

namespace App\Exports;

use App\Models\AcreditacionComite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IntegrantesExport implements FromCollection, WithHeadings
{
    protected $anio;
    protected $region;

    public function __construct($anio, $region)
    {
        $this->anio = $anio;
        $this->region = $region;
    }

    public function collection()
    {
        $integrantes = AcreditacionComite::obtenerIntegrantesPorRegionYAnio($this->anio, $this->region);

        return $integrantes;
    }

    public function headings(): array
    {
        return [
            'Distrito',
            'Municipio',
            'Folio Comité',
            'Integrante',
            'Celular',
            'Sexo',
            'Lengua Indígena'
        ];
    }
}
