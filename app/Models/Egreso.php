<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Egreso extends Model
{
    use HasFactory;

    // Especificar que 'fecha' es una fecha
    protected $dates = ['fecha'];

    protected $fillable = [
        'fecha',
        'tipo',
        'concepto',
        'monto',
        'compra_id',
        'tipo_pago', // 👈 agregado para que se guarde correctamente
    ];

    // Egreso.php
    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    
}