<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoMunicipio extends Model
{
    protected $table = 'catalogo_municipio';
    protected $primaryKey = 'ID';
    protected $fillable = ['Folio', 'Nombre', 'ID_distrito', 'nombre_presidente', 'telefono', 'correo'];

    // Relación de muchos a uno con el distrito
    public function distrito()
    {
        return $this->belongsTo(CatalogoDistrito::class, 'ID_distrito', 'ID');
    }

    // Relación correcta: Un municipio tiene muchas localidades
    public function localidades()
    {
        return $this->hasMany(CatalogoLocalidades::class, 'id_municipio_fk', 'ID');
    }

    // Relación de uno a muchos con los comités de acreditación
    public function comites()
    {
        return $this->hasMany(AcreditacionComite::class, 'id_catalogo_municipio_fk', 'ID');
    }

    public function reportes()
    {
        return $this->hasManyThrough(ReportesObra::class, CatalogoLocalidades::class, 'id_municipio_fk', 'id_localidad_fk', 'ID', 'id_localidad');
    }

    //esto se borrara despues a ver que pasa XD
    
    // public function obras()
    // {
    //     return $this->hasMany(CatalogoObra::class, 'id_municipio_fk', 'ID');
    // }

    //Scope para obtener municipios con comités filtrados por un ejercicio especifico
    public function scopeConComitesPorEjercicio($query, $año)
    {
        return $query->with([
            'distrito.region',
            'comites' => function ($comitesQuery) use ($año) {
                $comitesQuery->where('ejercicio', $año);
            },
            'comites.usuarioRegistro',
            'comites.usuarioCapacito',  // Relación con el usuario que registró el comité
        ]);
    }
}
