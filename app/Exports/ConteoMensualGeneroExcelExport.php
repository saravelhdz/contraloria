<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ConteoMensualGeneroExcelExport implements FromCollection, WithHeadings
{
    protected $conteoPorGenero;

    public function __construct($conteoPorGenero)
    {
        $this->conteoPorGenero = $conteoPorGenero;
    }

    public function collection()
    {
        $collection = collect();

        foreach ($this->conteoPorGenero as $region => $meses) {
            $row = ['region' => $region];
            foreach ($meses as $mes => $datos) {
                $row["hombres_mes_$mes"] = $datos['total_hombres'];
                $row["mujeres_mes_$mes"] = $datos['total_mujeres'];
            }
            $collection->push($row);
        }

        return $collection;
    }

    public function headings(): array
    {
        $headings = ['Región'];
        for ($i = 1; $i <= 12; $i++) {
            $headings[] = "Hombres Mes $i";
            $headings[] = "Mujeres Mes $i";
        }
        return $headings;
    }
}
