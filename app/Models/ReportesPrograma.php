<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportesPrograma extends Model
{
    use HasFactory;

    protected $table = 'reportes_programas';
    protected $primaryKey = 'id_reportes_programas';

    protected $fillable = [
        'id_municipio_fk',
        'id_enlace_fk',
        'id_programa_fk',
        'fecha_recibido',
        'fecha_captura',
        'trimestre',
        'forma_recepcion',
        'detalles_recepcion',
        'observaciones_relevantes',
        'tratamiento_observaciones',
        'archivo_reporte',
        'observaciones_programa',
    ];

    public function enlace()
    {
        return $this->belongsTo(User::class, 'id_enlace_fk');
    }
    
    public function programa()
    {
        return $this->belongsTo(CatalogoEnte::class, 'id_programa_fk');
    }

    public function municipio()
    {
        return $this->belongsTo(CatalogoMunicipio::class, 'id_municipio_fk');
    }
}
