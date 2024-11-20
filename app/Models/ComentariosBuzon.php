<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComentariosBuzon extends Model
{
    use HasFactory;

    // Especificar la tabla y la clave primaria
    protected $table = 'comentarios_buzones';
    protected $primaryKey = 'id_comentario_buzon';

    // Definir los campos asignables en masa
    protected $fillable = [
        'id_evaluarparamejorar_fk',
        'id_buzon_fk',
        'tramite_realizado',
        'nombre',
        'domicilio_promovente',
        'telefono_promovente',
        'correo_promovente',
        'fecha_hechos',
        'nombre_servidor',
        'tipo_comentario',
        'comentario',
        'multimedia',
        'abierto_por',
    ];

    // Definir relación con la tabla `catalogo_buzones`
    public function buzon()
    {
        return $this->belongsTo(CatalogoBuzon::class, 'id_buzon_fk', 'id_buzon');
    }

    // Definir relación con la tabla `users`
    public function usuario()
    {
        return $this->belongsTo(User::class, 'abierto_por', 'id');
    }
}
