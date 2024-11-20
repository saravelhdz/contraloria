<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IntegrantesComite extends Model
{   
    protected $table = 'integrantes_comites';
    protected $primaryKey = 'id_integrante_comite';

    protected $fillable = [
        'id_acreditacion_comite_fk',
        'nombre_completo',
        'sexo',
        'fecha_nacimiento',
        'ocupacion',
        'escolaridad',
        'lengua_indigena',
        'usa_computadora',
        'telefono',
        'celular',
        'acceso_internet',
        'domicilio',
        'correo',
        'archivo_ine',
        'archivo_protesta',
        'archivo_constancia',
        'archivo_fotografia',
        'observacion_identificacion',
        'observacion_fotografia',
        'observacion_carta',
        'observacion_constancia',
    ];

    // Relación inversa: Un integrante pertenece a un comité
    public function acreditacionComite()
    {
        return $this->belongsTo(AcreditacionComite::class, 'id_acreditacion_comite_fk', 'id_acreditacion');
    }
}
