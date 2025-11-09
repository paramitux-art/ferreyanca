<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Egreso;
use App\Models\CuentaBancaria;
use App\Models\CuentasPorCobrar;
use App\Models\CuentasPorPagar;

class PanelController extends Controller
{
    public function index()
    {
        // Total de ingresos = saldo inicial + ingresos de la tabla Ingreso
        //$totalIngresos = CuentaBancaria::sum('saldo_actual') + Ingreso::sum('monto');
        $totalIngresos = Ingreso::sum('monto'); // Solo ingresos registrados

        // Total de egresos = suma de egresos + abonos a cuentas por pagar
        $totalEgresos = Egreso::sum('monto');

        // Saldo total real = suma de todos los saldos actuales de cuentas bancarias
        $saldoTotal = CuentaBancaria::sum('saldo_actual');

        // Total por cobrar pendiente
        $totalPorCobrar = CuentasPorCobrar::sum('saldo_pendiente') ?? 0;

        // Total por pagar pendiente
        $totalPorPagar = CuentasPorPagar::sum('saldo_pendiente') ?? 0;

        return view('panel.index', compact(
            'totalIngresos',
            'totalEgresos',
            'saldoTotal',
            'totalPorCobrar',
            'totalPorPagar'
        ));
    }
}
