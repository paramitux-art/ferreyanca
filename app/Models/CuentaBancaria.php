<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaBancaria extends Model
{
    protected $table = 'cuentas_bancarias';

    protected $fillable = [
        'banco',
        'nombre_banco',
        'numero_cuenta',
        'tipo_cuenta',
        'saldo_actual',
        'saldo_efectivo',
        'saldo_ach',
        'saldo_yappy',
        'moneda',
        'metodo_pago',
        'deposito_efectivo',
        'ach',
        'yapy',
    ];

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoBancario::class);
    }

    // Saldo total de la cuenta
    public function saldoDisponible(): float
    {
        return $this->saldo_efectivo + $this->saldo_ach + $this->saldo_yappy;
    }

    // Función para aplicar un ingreso
    public function aplicarIngreso(float $monto, string $metodo_pago)
    {
        $this->increment('saldo_actual', $monto);
        if ($metodo_pago === 'Efectivo') $this->increment('saldo_efectivo', $monto);
        elseif ($metodo_pago === 'ACH') $this->increment('saldo_ach', $monto);
        elseif ($metodo_pago === 'Yapy') $this->increment('saldo_yappy', $monto);
    }

    // Función para revertir un ingreso o abono
    public function revertirIngreso(float $monto, string $metodo_pago)
    {
        $this->decrement('saldo_actual', $monto);
        if ($metodo_pago === 'Efectivo') $this->decrement('saldo_efectivo', $monto);
        elseif ($metodo_pago === 'ACH') $this->decrement('saldo_ach', $monto);
        elseif ($metodo_pago === 'Yapy') $this->decrement('saldo_yappy', $monto);
    }
}
