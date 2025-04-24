<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObservacionesRelevantes extends Model
{
    protected $table = 'catalogo_observaciones';
    protected $primaryKey = 'id_observacion';

    protected $fillable = [
        'observacion_relevante',
    ];
}
