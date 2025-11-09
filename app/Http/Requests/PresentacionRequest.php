<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PresentacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $presentaciones = $this->route('presentaciones');
        return [
            'nombre' => 'required|string|max:255',
        ];
    }
}