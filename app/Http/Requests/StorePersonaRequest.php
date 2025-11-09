<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePersonaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
{
    return [
        'tipo_persona' => 'required|in:natural,juridica',
        'razon_social' => 'required|string|max:80',
        'direccion' => 'required|string|max:80',
        'documento_id' => 'required|exists:documentos,id',
        'numero_documento' => 'required|string|max:20|unique:personas,numero_documento',
    ];
}

    public function messages()
    {
        return [
            'tipo_persona.required' => 'El tipo de persona es obligatorio.',
            'razon_social.required' => 'El nombre o razón social es obligatorio.',
            'direccion.required' => 'La dirección es obligatoria.',
            'documento_id.required' => 'El tipo de documento es obligatorio.',
            'documento_id.exists' => 'El tipo de documento seleccionado no es válido.',
            'numero_documento.required' => 'El número de documento es obligatorio.',
            'numero_documento.unique' => 'El número de documento ya está registrado.',
        ];
    }
}
