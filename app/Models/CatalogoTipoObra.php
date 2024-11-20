<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CatalogoTipoObra extends Model
{
    use HasFactory;

    protected $table = 'catalogo_tipo_obra';
    protected $primaryKey = 'id_tipo_obra';
    public $incrementing = true;
    protected $fillable = [
        'tipo_obra',
    ];

    // Define the relationship with CatalogoObra
    public function obras()
    {
        return $this->hasMany(CatalogoObra::class, 'id_tipoObra_fk', 'id_tipo_obra');
    }
}
