<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpcionProducto extends Model
{
    protected $table = 'opciones_productos';

    protected $fillable = [
        'nombre',
        'obligatorio',
        'multiple',
    ];

    public function variantes()
    {
        return $this->hasMany(VarianteOpcion::class, 'opcion_producto_id');
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'productos_opciones', 'opcion_producto_id', 'producto_id');
    }
}
