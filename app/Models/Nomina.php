<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nomina extends Model
{
    protected $table = 'nomina'; // Aseguramos que use tu nombre de tabla

    protected $fillable = [
        'empleado_id', 'fecha_inicio', 'fecha_fin', 'salario_base', 
        'horas_extras', 'total_pagado', 'tienda_id', 'user_id'
    ];

    protected $casts = ['fecha_inicio' => 'date', 'fecha_fin' => 'date'];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}