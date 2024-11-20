<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CatalogoRegion extends Model
{
    protected $table = 'catalogo_region';
    protected $primaryKey = 'ID';

    // Relación de uno a muchos con distritos
    public function distritos()
    {
        return $this->hasMany(CatalogoDistrito::class, 'ID_region', 'ID');
    }

}
