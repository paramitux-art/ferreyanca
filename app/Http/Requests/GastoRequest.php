<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GastoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fecha' => 'required|date',
            'tipo' => 'required|string',
            'concepto' => 'required|string',
            'monto' => 'required|numeric',
        ];
    }
}