<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'cliente_id',
        'direccion_id',
        'local_id',
        'rider_id',
        'estado',
        'rider_aceptado_at',
        'total',
        'notas',
        'metodo_pago',
    ];

    protected $casts = [
        'rider_aceptado_at' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function direccion()
    {
        return $this->belongsTo(Direccion::class);
    }

    public function local()
    {
        return $this->belongsTo(Local::class);
    }

    public function rider()
    {
        return $this->belongsTo(Riders::class);
    }

    public function productos()
    {
        return $this->hasMany(PedidoProducto::class);
    }
}
