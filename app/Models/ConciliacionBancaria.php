<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConciliacionBancaria extends Model
{

    protected $table = 'conciliaciones_bancarias';
    
    protected $fillable = ['cuenta_bancaria_id', 'fecha', 'saldo_libros', 'saldo_banco', 'observaciones'];

    public function cuentaBancaria()
    {
        return $this->belongsTo(CuentaBancaria::class);
    }

    // app/Models/ConciliacionBancaria.php

public function cuenta()
{
    return $this->belongsTo(CuentaBancaria::class, 'cuenta_bancaria_id');
}

}
