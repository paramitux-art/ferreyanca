<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $fillable = [
        'nombre', 'cedula', 'cargo', 'salario_base', 'tienda_id', 'fecha_contratacion', 'estado'
    ];

    protected $casts = ['fecha_contratacion' => 'date'];

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function nominas()
    {
        return $this->hasMany(Nomina::class);
    }

    public function horasExtras()
    {
        return $this->hasMany(HoraExtra::class);
    }
}