<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NominaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // O tu lógica de autorización
    }

    public function rules(): array
    {
        return [
            'empleado_id' => 'required|exists:empleados,id', // Asegura que el empleado exista
            'fecha' => 'required|date',
            'monto' => 'required|numeric|min:0',
        ];
    }

    // Puedes personalizar los mensajes de error aquí (opcional)
    public function messages()
    {
        return [
            'empleado_id.required' => 'El campo empleado es obligatorio.',
            'empleado_id.exists' => 'El empleado seleccionado no existe.',
            'fecha.required' => 'El campo fecha es obligatorio.',
            'fecha.date' => 'El campo fecha debe ser una fecha válida.',
            'monto.required' => 'El campo monto es obligatorio.',
            'monto.numeric' => 'El campo monto debe ser un número.',
            'monto.min' => 'El campo monto debe ser mayor o igual a 0.',
        ];
    }
}