<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentasPorCobrar extends Model
{
    protected $table = 'cuentas_por_cobrar';

    protected $fillable = ['venta_id', 'cliente_id', 'fecha', 'saldo_pendiente'];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'venta_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function abonos()
    {
        return $this->hasMany(AbonosCpc::class, 'cuenta_por_cobrar_id');
    }

    public function actualizarSaldo($monto)
    {
        $this->saldo_pendiente = max(0, $this->saldo_pendiente - $monto);
        $this->save();
    }
}
