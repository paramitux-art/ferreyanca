<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Arqueo extends Model {
    protected $fillable = ['fecha', 'monto_inicial', 'ingresos', 'egresos', 'saldo_final', 'user_id', 'tienda_id'];
    protected $casts = ['fecha' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function tienda() { return $this->belongsTo(Tienda::class); }
}