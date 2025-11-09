<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVentaTienda extends Model
{
    protected $table = 'detalle_venta_tienda';

    protected $fillable = [
        'detalle_venta_id',
        'tienda_id',
        'cantidad',
        'nombre_tienda',
    ];

    public function detalleVenta()
    {
        return $this->belongsTo(DetalleVenta::class);
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }
}
