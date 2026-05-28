<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Riders extends Authenticatable
{

    use HasApiTokens, HasFactory;

    protected $fillable = [
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'activo',
        'efectivo',
        'post_venta',
        'documento_identidad',
        'nacionalidad',
        'fecha_nacimiento',
        'tipo_vehiculo',
        'marca_vehiculo',
        'modelo_vehiculo',
        'placa',
        'email',
        'password',
        'foto',
        'banco',
        'numero_cuenta',
        'tipo_cuenta',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'activo'           => 'boolean',
            'efectivo'         => 'boolean',
            'post_venta'       => 'boolean',
            'fecha_nacimiento' => 'date',
        ];
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    /**
     * Nombre completo: primer + segundo nombre + apellidos.
     */
    public function getNombreCompletoAttribute(): string
    {
        return collect([
            $this->primer_nombre,
            $this->segundo_nombre,
            $this->primer_apellido,
            $this->segundo_apellido,
        ])->filter()->implode(' ');
    }

    /**
     * Nombre corto: primer nombre + primer apellido.
     */
    public function getNombreCortoAttribute(): string
    {
        return "{$this->primer_nombre} {$this->primer_apellido}";
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeEfectivo($query)
    {
        return $query->where('efectivo', true);
    }

    public function scopePostVenta($query)
    {
        return $query->where('post_venta', true);
    }
}
