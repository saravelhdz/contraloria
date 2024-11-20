<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatalogoTramites extends Model
{
    protected $table = 'catalogo_tramites';
    protected $primaryKey = 'id_catalogo_tramites';

    protected $fillable = ['tipo', 'nombre_tramite', 'id_dependencia_fk'];
}
