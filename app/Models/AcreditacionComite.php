<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class AcreditacionComite extends Model
{
    use HasFactory;
    protected $table = 'acreditacion_comites';
    protected $primaryKey = 'id_acreditacion';

    protected $fillable = [
        'id_catalogo_municipio_fk',
        'id_user_registro_fk',
        'ejercicio',
        'folio_comite',
        'nombramiento',
        'elaboracion_acreditacion',
        'acredito_en',
        'OIC',
        'acta_asamblea',
        'lista_asistencia',
        'datos_presidente',
        'estatus',
        'archivo_acta',
        'archivo_lista',
        'promocion_difusion',
        'fecha_validado',
        'fecha_capacitado',
        'archivo_datos_comite',
    ];

    protected static function boot()
    {
        parent::boot();

        // Evento que se ejecuta antes de crear un nuevo registro
        static::creating(function ($comite) {
            // Verificar si ya existe un comité para este municipio en el mismo ejercicio
            $exists = self::where('id_catalogo_municipio_fk', $comite->id_catalogo_municipio_fk)
                ->where('ejercicio', $comite->ejercicio)
                ->exists();

            if ($exists) {
                // Lanzar una excepción si ya existe un comité
                throw new \Exception('Ya existe un comité registrado para este municipio en el ejercicio ' . $comite->ejercicio . '.');
            }
        });
    }

    // Relación de muchos a uno con el municipio
    public function municipio()
    {
        return $this->belongsTo(CatalogoMunicipio::class, 'id_catalogo_municipio_fk', 'ID');
    }

    // Relación de muchos a uno con el usuario que registró el comité
    public function usuarioRegistro()
    {
        return $this->belongsTo(User::class, 'id_user_registro_fk', 'id');
    }

    public function usuarioCapacito()
    {
        return $this->belongsTo(User::class, 'id_user_capacito_fk', 'id');
    }

    public function integrantes()
    {
        return $this->hasMany(IntegrantesComite::class, 'id_acreditacion_comite_fk', 'id_acreditacion');
    }

    public function getEstatusInfoAttribute()
    {
        $estatuses = [
            0 => ['texto' => 'Comité registrado', 'badge' => 'badge bg-primary'],
            1 => ['texto' => 'Comité e integrantes registrados', 'badge' => 'badge bg-secondary text-light'],
            2 => ['texto' => 'Comité y documentación registrados', 'badge' => 'badge bg-secondary text-light'],
            3 => ['texto' => 'Listo para validar', 'badge' => 'badge bg-info'],
            4 => ['texto' => 'Comité validado', 'badge' => 'badge bg-success'],
            5 => ['texto' => 'Revisar información', 'badge' => 'badge bg-warning'],
            6 => ['texto' => 'Comité validado y capacitado', 'badge' => 'badge bg-success'],
        ];

        return $estatuses[$this->attributes['estatus']] ?? ['texto' => 'Desconocido', 'badge' => 'badge bg-dark'];
    }


    protected $dates = [
        'nombramiento',
        'acreditacion',
        'elaboracion_acreditacion',
        'fecha_validado',
    ];

    public function updateStatus()
    {
        // Verificar si ambos archivos de asamblea están presentes
        $hasAsambleaDocs = !empty($this->archivo_acta) && !empty($this->archivo_lista) && !empty($this->archivo_datos_municipio);

        // Obtener los integrantes relacionados al comité
        $comiteIntegrantes = IntegrantesComite::where('id_acreditacion_comite_fk', $this->id_acreditacion)->get();

        // Verificar si todos los integrantes tienen la documentación completa
        $documentFields = ['archivo_ine', 'archivo_protesta', 'archivo_constancia', 'archivo_fotografia'];
        $allDocumentsUploaded = $comiteIntegrantes->every(function ($integrante) use ($documentFields) {
            foreach ($documentFields as $field) {
                if (empty($integrante->{$field})) {
                    return false;
                }
            }
            return true;
        });

        // Determinar el estatus basado en las condiciones
        if ($allDocumentsUploaded && $hasAsambleaDocs) {
            // Si todos los documentos de los integrantes y los archivos de asamblea están completos
            $this->estatus = 3;
        } elseif ($hasAsambleaDocs) {
            // Si solo los documentos del comité están completos
            $this->estatus = 2;
        } elseif ($allDocumentsUploaded) {
            // Si solo los documentos de todos los integrantes están completos
            $this->estatus = 1;
        }

        $this->saveQuietly(); // Usar saveQuietly para evitar un bucle infinito de eventos `saved`
    }

    // Método para verificar la acreditación de un municipio en un año específico 
    public static function estaAcreditado($municipioId, $anio, $estatusValidos = [4, 6])
    {
        return self::where('id_catalogo_municipio_fk', $municipioId)
            ->where('ejercicio', $anio)
            ->whereIn('estatus', $estatusValidos)
            ->exists();
    }

     // Método para obtener los integrantes según región y año
     public static function obtenerIntegrantesPorRegionYAnio($anio, $region)
     {
         return DB::table('acreditacion_comites as ac') // Alias explícito para la tabla
             ->join('catalogo_municipio as cm', 'ac.id_catalogo_municipio_fk', '=', 'cm.ID')
             ->join('catalogo_distrito as cd', 'cm.ID_distrito', '=', 'cd.ID')
             ->join('catalogo_region as cr', 'cd.ID_region', '=', 'cr.ID')
             ->join('integrantes_comites as ic', 'ac.id_acreditacion', '=', 'ic.id_acreditacion_comite_fk')
             ->where('ac.ejercicio', $anio) // Filtrar por ejercicio (año)
             ->where('cr.Nombre', $region) // Filtrar por región
             ->whereIn('ac.estatus', [4, 6]) // Filtrar por estatus válido
             ->select(
                 'cd.Nombre as distrito',
                 'cm.Nombre as municipio',
                 'ac.folio_comite',
                 'ic.nombre_completo as integrante',
                 'ic.celular as celular',
                 'ic.sexo as sexo',
                 'ic.lengua_indigena as lengua_indigena'
             )
             ->get(); // Ejecutar y obtener los resultados
     }


}
