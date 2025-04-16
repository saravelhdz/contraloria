<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;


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

    public static function obtenerMontosPorRegion($fechaInicio, $fechaFin)
    {
        return DB::table('reportes_obra as ro')
            ->join('catalogo_obras as co', 'ro.id_obra_fk', '=', 'co.id_catalogo_obras')
            ->join('catalogo_localidades as cl', 'co.id_localidad_fk', '=', 'cl.id_localidad')
            ->join('catalogo_municipio as cm', 'cl.id_municipio_fk', '=', 'cm.ID')
            ->join('catalogo_distrito as cd', 'cm.ID_distrito', '=', 'cd.ID')
            ->join('catalogo_region as cr', 'cd.ID_region', '=', 'cr.ID')
            ->select('cr.ID as region_id', 'cr.Nombre as region_nombre', DB::raw('SUM(co.monto_obra) AS total_monto'))
            ->whereBetween('ro.fecha_recibido', [$fechaInicio, $fechaFin])
            ->groupBy('cr.ID', 'cr.Nombre')
            ->get();
    }   
}
