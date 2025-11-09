<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbonosCpc extends Model
{
    use HasFactory;

    protected $table = 'abonos_cpc'; 

    protected $fillable = [
        'cuenta_por_cobrar_id',
        'venta_id',
        'monto',
        'fecha',
        'metodo_pago', 
    ];

    public function cuentaPorCobrar()
    {
        return $this->belongsTo(CuentasPorCobrar::class, 'cuenta_por_cobrar_id');
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }
}
