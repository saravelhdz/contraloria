<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;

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

    public static function obtenerReportePorTrimestre($fechaInicio, $fechaFin, $ejercicio)
    {
        return DB::select("
            SELECT
              region.id_region,
              region.region,
              region.num_municipios,
              region.total_acreditados,
              COUNT(DISTINCT reporte.id_municipio) AS comites_con_reporte,

              COUNT(DISTINCT CASE WHEN reporte.trimestre = 1 THEN ac.id_catalogo_municipio_fk END) AS trim1_total,
              ROUND((COUNT(DISTINCT CASE WHEN reporte.trimestre = 1 THEN ac.id_catalogo_municipio_fk END) * 100.0) / region.total_acreditados, 2) AS trim1_porcentaje,

              COUNT(DISTINCT CASE WHEN reporte.trimestre = 2 THEN ac.id_catalogo_municipio_fk END) AS trim2_total,
              ROUND((COUNT(DISTINCT CASE WHEN reporte.trimestre = 2 THEN ac.id_catalogo_municipio_fk END) * 100.0) / region.total_acreditados, 2) AS trim2_porcentaje,

              COUNT(DISTINCT CASE WHEN reporte.trimestre = 3 THEN ac.id_catalogo_municipio_fk END) AS trim3_total,
              ROUND((COUNT(DISTINCT CASE WHEN reporte.trimestre = 3 THEN ac.id_catalogo_municipio_fk END) * 100.0) / region.total_acreditados, 2) AS trim3_porcentaje,

              COUNT(DISTINCT CASE WHEN reporte.trimestre = 4 THEN ac.id_catalogo_municipio_fk END) AS trim4_total,
              ROUND((COUNT(DISTINCT CASE WHEN reporte.trimestre = 4 THEN ac.id_catalogo_municipio_fk END) * 100.0) / region.total_acreditados, 2) AS trim4_porcentaje,

              COALESCE(SUM(reporte.total_obra), 0) AS total_reportes_obra,
              COALESCE(SUM(reporte.total_programas), 0) AS total_reportes_programas,
              COALESCE(SUM(reporte.total_obra + reporte.total_programas), 0) AS total_reportes,

              region.total_acreditados - COUNT(DISTINCT ac.id_catalogo_municipio_fk) AS municipios_faltantes

            FROM (
                SELECT
                  cr.ID AS id_region,
                  cr.Nombre AS region,
                  COUNT(DISTINCT cm.ID) AS num_municipios,
                  COUNT(DISTINCT CASE WHEN ac.estatus = 6 AND ac.ejercicio = :ejercicio THEN ac.id_catalogo_municipio_fk END) AS total_acreditados
                FROM catalogo_region cr
                  LEFT JOIN catalogo_distrito cd ON cd.ID_region = cr.ID
                  LEFT JOIN catalogo_municipio cm ON cm.ID_distrito = cd.ID
                  LEFT JOIN acreditacion_comites ac ON ac.id_catalogo_municipio_fk = cm.ID
                GROUP BY cr.ID, cr.Nombre
            ) AS region

            INNER JOIN acreditacion_comites ac 
              ON ac.id_catalogo_municipio_fk IN (
                SELECT id_catalogo_municipio_fk
                FROM acreditacion_comites
                WHERE estatus = 6 AND ejercicio = :ejercicio
              )

            INNER JOIN catalogo_municipio cm ON ac.id_catalogo_municipio_fk = cm.ID
            INNER JOIN catalogo_distrito cd ON cm.ID_distrito = cd.ID
            INNER JOIN catalogo_region cr ON cd.ID_region = cr.ID AND cr.ID = region.id_region

            INNER JOIN (
              SELECT
                cm.ID AS id_municipio,
                QUARTER(rp.fecha_recibido) AS trimestre,
                0 AS total_obra,
                1 AS total_programas
              FROM reportes_programas rp
                INNER JOIN catalogo_localidades cl ON rp.id_localidad_fk = cl.id_localidad
                INNER JOIN catalogo_municipio cm ON cl.id_municipio_fk = cm.ID
              WHERE rp.fecha_recibido BETWEEN :fecha_inicio AND :fecha_fin

              UNION ALL

              SELECT
                cm.ID AS id_municipio,
                QUARTER(ro.fecha_recibido) AS trimestre,
                1 AS total_obra,
                0 AS total_programas
              FROM reportes_obra ro
                LEFT JOIN catalogo_obras co ON ro.id_obra_fk = co.id_catalogo_obras
                LEFT JOIN catalogo_localidades cl ON COALESCE(co.id_localidad_fk, ro.id_localidad_fk) = cl.id_localidad
                LEFT JOIN catalogo_municipio cm ON cl.id_municipio_fk = cm.ID
              WHERE ro.fecha_recibido BETWEEN :fecha_inicio AND :fecha_fin
            ) AS reporte ON reporte.id_municipio = ac.id_catalogo_municipio_fk

            WHERE ac.estatus = 6 AND ac.ejercicio = :ejercicio

            GROUP BY region.id_region, region.region, region.total_acreditados, region.num_municipios
            ORDER BY region.id_region
        ", [
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'ejercicio' => $ejercicio,
        ]);
    }

}
