<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    protected $fillable = [
        'fecha', 'tipo', 'concepto', 'monto', 'metodo_pago', 
        'numero_documento', 'tienda_id', 'user_id', 'estado'
    ];

    protected $casts = ['fecha' => 'date'];

    public function tienda()
    {
        return $this->belongsTo(Tienda::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // No hay relación directa con egresos, pero podemos simularla
    public function egreso()
    {
        return Egreso::where('fecha', $this->fecha)
                     ->where('concepto', $this->concepto)
                     ->where('monto', $this->monto)
                     ->where('tipo', 'gasto')
                     ->first();
    }
}