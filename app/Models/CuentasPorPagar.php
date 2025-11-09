<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CuentasPorPagar extends Model
{
    use HasFactory;

    protected $table = 'cuentas_por_pagar';

    protected $fillable = [
        'compra_id',
        'proveedor_id',
        'monto_total',
        'saldo_pendiente',
        'fecha_emision',
        'fecha_vencimiento',
        'estado',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_vencimiento' => 'date',
    ];

    /**
     * 🔗 Relación: Una cuenta por pagar pertenece a una compra.
     */
    public function compra()
    {
        return $this->belongsTo(Compra::class, 'compra_id');
    }

    /**
     * 🔗 Relación: Una cuenta por pagar pertenece a un proveedor.
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /**
     * 🔗 Relación: Una cuenta por pagar puede tener muchos abonos.
     */
    public function abonos()
    {
        return $this->hasMany(AbonosCpp::class, 'cuenta_por_pagar_id');
    }

    /**
     * 🔢 Accesor: Calcula el total abonado automáticamente.
     */
    public function getTotalAbonadoAttribute()
    {
        return $this->abonos ? $this->abonos->sum('monto') : 0;
    }

    /**
     * 🔢 Accesor: Calcula el saldo actual automáticamente.
     */
    public function getSaldoActualAttribute()
    {
        $totalAbonado = $this->total_abonado;
        return max(0, $this->monto_total - $totalAbonado);
    }
}
