<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoLocal extends Model
{
    protected $table = 'tipos_locales';

    protected $fillable = [
        'nombre',
    ];

    public function locales()
    {
        return $this->hasMany(Local::class, 'tipo_local_id');
    }
}
