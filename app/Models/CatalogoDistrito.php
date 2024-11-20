<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoDistrito extends Model
{
    protected $table = 'catalogo_distrito';
    protected $primaryKey = 'ID';

    // Relación de muchos a uno con la región
    public function region()
    {
        return $this->belongsTo(CatalogoRegion::class, 'ID_region', 'ID');
    }

    // Relación de uno a muchos con municipios
    public function municipios()
    {
        return $this->hasMany(CatalogoMunicipio::class, 'ID_distrito', 'ID');
    }
}
