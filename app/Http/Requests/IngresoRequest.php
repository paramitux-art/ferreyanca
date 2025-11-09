<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IngresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // O tu lógica de autorización
    }

    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'tipo' => 'required|string|max:255',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha debe ser válida.',
            'tipo.required' => 'El tipo es obligatorio.',
            'tipo.max' => 'El tipo no debe exceder los 255 caracteres.',
            'concepto.required' => 'El concepto es obligatorio.',
            'concepto.max' => 'El concepto no debe exceder los 255 caracteres.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser numérico.',
            'monto.min' => 'El monto debe ser mayor o igual a 0.',
        ];
    }
}