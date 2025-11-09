<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CajaEfectivo extends Model
{
    protected $table = 'caja_efectivo';
    protected $fillable = ['monto','tipo_movimiento','concepto','fecha'];
}
