<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Cliente extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'password',
        'observaciones',
    ];

    protected $hidden = [
        'password',
    ];

    public function direcciones()
    {
        return $this->hasMany(Direccion::class, 'cliente_id');
    }

    public function initials(): string
{
    return collect(explode(' ', $this->nombre))
        ->map(fn($word) => strtoupper($word[0]))
        ->take(2)
        ->implode('');
}
}
