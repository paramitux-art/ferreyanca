<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAjuste extends Model
{
    use HasFactory;

    protected $table = 'stock_ajustes';

    protected $fillable = [
        'producto_id',
        'tienda_id',
        'descripcion',
        'cantidad_anterior',
        'cantidad_nueva',
        'cantidad_ajustada',
        'motivo',
        'usuario_id',
        'fecha_movimiento',
    ];
    

    // Relaciones
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }
}
