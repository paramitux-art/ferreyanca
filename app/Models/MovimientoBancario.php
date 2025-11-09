<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovimientoBancario extends Model
{
    use HasFactory;

    // Nombre correcto de la tabla en la base de datos
    protected $table = 'movimientos_bancarios';

   protected $fillable = [
        'cuenta_bancaria_id',
        'fecha',
        'tipo',
        'monto',
        'detalle',
        'ingreso_id',
        'egreso_id',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'monto' => 'float',
    ];

    // Relación con CuentaBancaria
    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class, 'cuenta_bancaria_id');
    }

    public function cuenta()
    {
        return $this->belongsTo(CuentaBancaria::class, 'cuenta_bancaria_id');
    }
}
