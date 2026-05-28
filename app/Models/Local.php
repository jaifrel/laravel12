<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Local extends Model
{
    protected $table = 'locales';

    protected $fillable = [
        'tipo_local_id',
        'nombre',
        'direccion',
        'telefono',
        'logo',
        'estatus',
        'ruc',
        'banco',
        'cuenta_bancaria',
        'tipo_cuenta',
    ];

    public function tipoLocal()
    {
        return $this->belongsTo(TipoLocal::class, 'tipo_local_id');
    }

    public function categorias()
    {
        return $this->belongsToMany(Categoria::class, 'locales_categorias', 'local_id', 'categoria_id');
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'local_id');
    }
}
