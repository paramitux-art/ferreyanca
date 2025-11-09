<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CuentaBancaria;

class CuentaBancariaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear cuenta para Efectivo
        CuentaBancaria::updateOrCreate(
            ['metodo_pago' => 'efectivo'],
            [
                'nombre_banco' => 'Caja Efectivo',
                'numero_cuenta' => '0000-0000-0000',
                'tipo_cuenta' => 'Corriente',
                'saldo_actual' => 0.00,
                'saldo_efectivo' => 0.00,
                'saldo_ach' => 0.00,
                'saldo_yappy' => 0.00,
                'moneda' => 'USD',
            ]
        );

        // Crear cuenta para ACH
        CuentaBancaria::updateOrCreate(
            ['metodo_pago' => 'ach'],
            [
                'nombre_banco' => 'Banco ACH',
                'numero_cuenta' => '1111-1111-1111',
                'tipo_cuenta' => 'Corriente',
                'saldo_actual' => 0.00,
                'saldo_efectivo' => 0.00,
                'saldo_ach' => 0.00,
                'saldo_yappy' => 0.00,
                'moneda' => 'USD',
            ]
        );

        // Crear cuenta para Yappy
        CuentaBancaria::updateOrCreate(
            ['metodo_pago' => 'yappy'],
            [
                'nombre_banco' => 'Yappy Panamá',
                'numero_cuenta' => '2222-2222-2222',
                'tipo_cuenta' => 'Corriente',
                'saldo_actual' => 0.00,
                'saldo_efectivo' => 0.00,
                'saldo_ach' => 0.00,
                'saldo_yappy' => 0.00,
                'moneda' => 'USD',
            ]
        );
    }
}
