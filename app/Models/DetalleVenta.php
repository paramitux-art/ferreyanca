<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $fillable = [
        'venta_id', 'producto_id', 'cantidad', 'precio', 'precio_venta', 'impuesto', 'descuento'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function tiendas()
    {
        return $this->hasMany(DetalleVentaTienda::class, 'detalle_venta_id');
    }
}
