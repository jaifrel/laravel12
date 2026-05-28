<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'local_id',
        'nombre',
        'precio',
        'descripcion',
        'imagen',
        'estatus',
    ];

    public function local()
    {
        return $this->belongsTo(Local::class, 'local_id');
    }

    public function categorias()
    {
        return $this->belongsToMany(CategoriaProducto::class, 'productos_categorias', 'producto_id', 'categoria_producto_id');
    }

    public function opciones()
    {
        return $this->belongsToMany(OpcionProducto::class, 'productos_opciones', 'producto_id', 'opcion_producto_id');
    }
}
