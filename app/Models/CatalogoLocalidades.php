<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoLocalidades extends Model
{
    protected $table = 'catalogo_localidades';
    protected $primaryKey = 'id_localidad';
    protected $fillable = ['id_municipio_fk', 'localidad_nombre', 'ambito'];

    // Relación de muchos a uno con el municipio
   /*  public function municipio()
    {
        return $this->belongsTo(CatalogoMunicipio::class, 'id_municipio_fk', 'ID');
    } */

    public function municipio()
    {
        return $this->belongsTo(CatalogoMunicipio::class, 'id_municipio_fk');
    }


    public function obras()
    {
        return $this->hasMany(CatalogoObra::class, 'id_localidad_fk', 'ID');
    }

    public function reportes()
    {
        return $this->hasMany(ReportesObra::class, 'id_localidad_fk');
    }

}
