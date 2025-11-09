<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'fecha_hora', 'tipo_pago', 'tienda_id', 'cliente_id', 'comprobante_id',
        'numero_comprobante', 'impuesto', 'total', 'estado', 'user_id', 'monto_pagado'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'tienda_id' => 'integer',
    ];

    // Quité el append dinámico para evitar conflictos; puedes agregarlo si lo necesitas
    // protected $appends = ['monto_pagado'];

    protected static function booted()
    {
        static::updated(function ($venta) {
            // Solo recalcular totales (no tocar cuentas por cobrar aquí).
            $venta->recalcularTotal();
        });
    }

    // Relaciones
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'detalle_ventas', 'venta_id', 'producto_id')
                    ->withPivot('cantidad', 'precio_venta', 'impuesto', 'descuento')
                    ->withTimestamps();
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function comprobante()
    {
        return $this->belongsTo(Comprobante::class);
    }

    public function cuentasPorCobrar()
    {
        return $this->hasMany(CuentasPorCobrar::class);
    }

    public function ingresos()
    {
        return $this->hasMany(Ingreso::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Recalcula total e impuesto de la venta.
     * IMPORTANTE: no actualiza cuentas por cobrar/montos pagados aquí.
     */
    public function recalcularTotal()
    {
        $total = 0;
        $impuestoTotal = 0;

        foreach ($this->detalles()->get() as $detalle) {
            $taxData = \App\Services\TaxService::calculateProductTax($detalle->precio_venta, $detalle->cantidad);
            $total += ($taxData['total'] ?? 0) - ($detalle->descuento ?? 0);
            $impuestoTotal += ($taxData['tax'] ?? 0);
        }

        // Evitar actualizaciones innecesarias (y evitar loops)
        $needsUpdate = ($this->impuesto != $impuestoTotal) || ($this->total != $total);

        if ($needsUpdate) {
            $this->update([
                'impuesto' => $impuestoTotal,
                'total' => $total,
            ]);
        }
    }
}
