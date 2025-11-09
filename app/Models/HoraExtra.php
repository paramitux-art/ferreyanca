<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoraExtra extends Model
{
    protected $table = 'horas_extras';
    
    protected $fillable = ['empleado_id', 'fecha', 'horas', 'tarifa_hora_extra', 'monto'];

    protected $casts = ['fecha' => 'date'];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }
}