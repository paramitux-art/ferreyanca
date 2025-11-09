<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingreso extends Model
{
    protected $table = 'ingresos'; 
    
    protected $fillable = [
        'fecha', 'tipo', 'concepto', 'monto', 'venta_id', 'metodo_pago'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    protected $casts = [
        'fecha' => 'datetime',
    ];
}
