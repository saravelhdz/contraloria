<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComitesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $municipios;

    public function __construct(Collection $municipios)
    {
        $this->municipios = $municipios;
    }

    public function collection()
    {
        return $this->municipios;
    }

    public function headings(): array
    {
        return [
            'Folio',
            'Municipio',
            'Distrito',
            'Región',
            'Sistema Electoral',
            'Fecha Acreditación',
            'Enlace Acreditación',
            'Fecha Capacitación',
            'Capacitador',
            'Estatus',
        ];
    }

    public function map($municipio): array
    {
        $comite = $municipio->comites->first();

        return [
            $comite ? $comite->folio_comite : 'S/F',
            $municipio->Nombre,
            $municipio->distrito->Nombre,
            $municipio->distrito->region->Nombre,
            $municipio->sistema_electoral,
            $comite && $comite->elaboracion_acreditacion ? \Carbon\Carbon::parse($comite->fecha_validado)->format('d/m/Y') : 'S/A',
            $comite && $comite->usuarioRegistro ? $comite->usuarioRegistro->name : '-',
            $comite && $comite->fecha_capacitado ? \Carbon\Carbon::parse($comite->fecha_capacitado)->format('d/m/Y') : 'S/C',
            $comite && $comite->usuarioCapacito ? $comite->usuarioCapacito->name : '-',
            $comite ? $comite->estatus_info['texto'] : 'Sin comité',
        ];
    }
}
