<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRiderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [
            'primer_nombre'       => ['required', 'string', 'max:100'],
            'segundo_nombre'      => ['nullable', 'string', 'max:100'],
            'primer_apellido'     => ['required', 'string', 'max:100'],
            'segundo_apellido'    => ['nullable', 'string', 'max:100'],
            'documento_identidad' => ['required', 'string', 'max:100'],
            'nacionalidad'        => ['required', 'string', 'max:100'],
            'fecha_nacimiento'    => ['required', 'date', 'before:today'],
            'tipo_vehiculo'       => ['required', 'string', 'max:100'],
            'marca_vehiculo'      => ['required', 'string', 'max:100'],
            'modelo_vehiculo'     => ['required', 'string', 'max:100'],
            'placa'               => ['required', 'string', 'max:6'],
            'email' => ['required', 'email', 'max:255', 'unique:riders,email,' . $this->route('rider')->id],
            'foto'                => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'banco'               => ['nullable', 'string', 'max:100'],
            'numero_cuenta'       => ['nullable', 'string', 'max:100'],
            'tipo_cuenta'         => ['nullable', 'in:ahorro,corriente'],
            'activo'              => ['boolean'],
            'efectivo'            => ['boolean'],
            'post_venta'          => ['boolean'],
            'password'            => ['nullable', 'string', 'min:8', 'confirmed'], // 👈 agrega esto
        ];
    }

    public function attributes(): array
    {
        return [
            'primer_nombre'       => 'primer nombre',
            'segundo_nombre'      => 'segundo nombre',
            'primer_apellido'     => 'primer apellido',
            'segundo_apellido'    => 'segundo apellido',
            'documento_identidad' => 'documento de identidad',
            'nacionalidad'        => 'nacionalidad',
            'fecha_nacimiento'    => 'fecha de nacimiento',
            'tipo_vehiculo'       => 'tipo de vehículo',
            'marca_vehiculo'      => 'marca del vehículo',
            'modelo_vehiculo'     => 'modelo del vehículo',
            'placa'               => 'placa',
            'email'               => 'correo electrónico',
            'banco'               => 'banco',
            'numero_cuenta'       => 'número de cuenta',
            'tipo_cuenta'         => 'tipo de cuenta',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'activo'     => $this->boolean('activo'),
            'efectivo'   => $this->boolean('efectivo'),
            'post_venta' => $this->boolean('post_venta'),
            'placa'      => strtoupper($this->placa ?? ''),
        ]);
    }
}
