<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ConteoMensualExcelExport implements FromCollection, WithHeadings
{
    protected $conteoPorMes;

    public function __construct($conteoPorMes)
    {
        $this->conteoPorMes = $conteoPorMes;
    }

    public function collection()
    {
        // Estructura la colección para la exportación
        $collection = collect();

        foreach ($this->conteoPorMes as $region => $meses) {
            $row = ['region' => $region];
            foreach ($meses as $mes => $datos) {
                $row["comites_mes_$mes"] = $datos['total_comites'];
                $row["integrantes_mes_$mes"] = $datos['total_integrantes'];
            }
            $collection->push($row);
        }

        return $collection;
    }

    public function headings(): array
    {
        $headings = ['Región'];
        for ($i = 1; $i <= 12; $i++) {
            $headings[] = "Comités Mes $i";
            $headings[] = "Integrantes Mes $i";
        }
        return $headings;
    }
}