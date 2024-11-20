<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoEnte extends Model
{
    protected $table = 'catalogo_entes';
    protected $primaryKey = 'id_catalogo_dependencias';

    protected $fillable = ['tipo', 'nombre_dependencia_programa'];
}
