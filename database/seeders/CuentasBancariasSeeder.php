<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CuentaBancaria; 

class CuentasBancariasSeeder extends Seeder
{
    public function run(): void
    {
        $cuentas = [
            [
                'nombre_banco'   => 'Banco Nacional',
                'numero_cuenta'  => '1234567890',
                'tipo_cuenta'    => 'Corriente',
                'saldo_actual'   => 1000.00,
                'saldo_efectivo' => 500.00,
                'saldo_ach'      => 300.00,
                'saldo_yappy'    => 200.00,
                'moneda'         => 'USD',
                'metodo_pago'    => 'ACH',
            ],
            [
                'nombre_banco'   => 'Banco General',
                'numero_cuenta'  => '0987654321',
                'tipo_cuenta'    => 'Ahorros',
                'saldo_actual'   => 2000.00,
                'saldo_efectivo' => 1000.00,
                'saldo_ach'      => 700.00,
                'saldo_yappy'    => 300.00,
                'moneda'         => 'USD',
                'metodo_pago'    => 'Yappy',
            ],
        ];

        foreach ($cuentas as $cuenta) {
            CuentaBancaria::updateOrInsert(
                ['metodo_pago' => $cuenta['metodo_pago']],
                $cuenta
            );
        }
    }
}
