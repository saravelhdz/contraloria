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
        'id_localidad_fk',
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
        'tipo_apoyo',
        'importe_entregado',
        'beneficiarios_hombres',
        'beneficiarios_mujeres',
        'beneficiarios_ninos',
        'beneficiarios_ninas',
    ];

    public function enlace()
    {
        return $this->belongsTo(User::class, 'id_enlace_fk');
    }
    
    public function programa()
    {
        return $this->belongsTo(CatalogoEnte::class, 'id_programa_fk');
    }

    public function localidad()
    {
        return $this->belongsTo(CatalogoLocalidades::class, 'id_localidad_fk');
    }
}
