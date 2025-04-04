<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportesObra extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'reportes_obra';

    // Clave primaria
    protected $primaryKey = 'id_reportes_obra';

    // Los campos que pueden ser asignados de manera masiva
    protected $fillable = [
        'fecha_recibido',
        'fecha_captura',
        'gastos',
        'trimestre',
        'forma_recepcion',
        'detalles_recepcion',
        'observaciones_relevantes',
        'tratamiento_observaciones',
        'id_enlace_fk',
        'id_obra_fk',
        'id_localidad_fk',
        'created_at',
        'updated_at',
        'archivo_reporte',
    ];

    protected $dates = [
        'fecha_recibido',
        'fecha_captura',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_enlace_fk', 'id');
    }

    /* public function obra()
    {
        return $this->belongsTo(CatalogoObra::class, 'id_obra_fk', 'id_catalogo_obras');
    } */

    public function obra()
    {
        return $this->belongsTo(CatalogoObra::class, 'id_obra_fk');
    }

    /* public function localidad()
    {
        return $this->belongsTo(CatalogoLocalidades::class, 'id_localidad_fk', 'id_localidad');
    } */

    public function localidad()
    {
        return $this->belongsTo(CatalogoLocalidades::class, 'id_localidad_fk');
    }

    public function enlace()
    {
        return $this->belongsTo(User::class, 'id_enlace_fk');
    }
}
