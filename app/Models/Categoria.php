<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'icono',
    ];

    public function locales()
    {
        return $this->belongsToMany(Local::class, 'locales_categorias', 'categoria_id', 'local_id');
    }
}
