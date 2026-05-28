<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianteOpcion extends Model
{
    protected $table = 'variantes_opciones';

    protected $fillable = [
        'opcion_producto_id',
        'nombre',
        'precio_adicional',
    ];

    public function opcion()
    {
        return $this->belongsTo(OpcionProducto::class, 'opcion_producto_id');
    }
}
