<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LineaAnticorrupcion extends Model
{
    use HasFactory;

    use HasFactory;

    // Especifica el nombre de la tabla
    protected $table = 'linea_anticorrupcion';

    // Llave primaria de la tabla
    protected $primaryKey = 'id_linea';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_ente_fk',
        'registro_user_fk',
        'tipo_comentario',
        'tramite_realizado',
        'nombre_persona',
        'fecha_hechos',
        'domicilio_promovente',
        'telefono',
        'correo',
        'nombre_servidor',
        'comentario',
        'observacion'
    ];

    public function ente()
    {
        return $this->belongsTo(CatalogoEnte::class, 'id_ente_fk', 'id_catalogo_dependencias');
    }


}
