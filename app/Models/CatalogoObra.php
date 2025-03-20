<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CatalogoObra extends Model
{
    use HasFactory;

    protected $table = 'catalogo_obras';
    protected $primaryKey = 'id_catalogo_obras';

    protected $fillable = [
        'id_localidad_fk',
        'nombre_obra',
        'monto_obra',
        'estatus',
        'id_tipoObra_fk',
        'fecha_inicio',
        'fecha_termino',
        'recurso_obra',
        'porcentajes_recurso'
    ];

    // Esto tambien se borrara 
    // public function municipio()
    // {
    //     return $this->belongsTo(CatalogoMunicipio::class, 'id_municipio_fk', 'ID');
    // }
    public function localidad()
{
    return $this->belongsTo(CatalogoLocalidades::class, 'id_localidad_fk', 'id_localidad');
}

    public function tipoObra()
    {
        return $this->belongsTo(CatalogoTipoObra::class, 'id_tipoObra_fk', 'id_tipo_obra');
    }

    public function reportes()
    {
        return $this->hasMany(ReportesObra::class, 'id_obra_fk', 'id_catalogo_obras');
    }
}
