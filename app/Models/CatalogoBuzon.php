<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CatalogoBuzon extends Model
{
    use HasFactory;

    // Especifica el nombre de la tabla
    protected $table = 'catalogo_buzones';

    // Llave primaria de la tabla
    protected $primaryKey = 'id_buzon';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'numero_buzon',
        'ubicacion',
        'region_fk',
        'ente_fk',
        'created_at',
        'updated_at'
    ];

    public function ente()
    {
        return $this->belongsTo(CatalogoEnte::class, 'ente_fk', 'id_catalogo_dependencias');
    }

    /**
     * Relación con el modelo CatalogoRegion.
     * Un buzón pertenece a una región.
     */
    public function region()
    {
        return $this->belongsTo(CatalogoRegion::class, 'region_fk', 'ID');
    }

    public function comentarios()
    {
        return $this->hasMany(ComentariosBuzon::class, 'id_buzon_fk', 'id_buzon');
    }
}
