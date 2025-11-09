<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'personas';

    protected $fillable = [
        'razon_social', // Sin tilde, como en la tabla
        'direccion',
        'tipo_persona',
        'documento_id',
        'numero_documento',
        'estado',
    ];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function proveedor()
    {
        return $this->hasOne(Proveedor::class);
    }

    public function cliente()
    {
        return $this->hasOne(Cliente::class, 'persona_id');
    }
}