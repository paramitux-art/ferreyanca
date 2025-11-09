<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Egreso;
use App\Models\CuentaBancaria;
use App\Models\CuentasPorCobrar;
use App\Models\CuentasPorPagar;

use Spatie\Permission\Middleware\PermissionMiddleware;

class SaldoController extends Controller
{
    public function __construct()
    {
        // Solo usuarios con permiso 'ver-saldos' pueden acceder
        $this->middleware(PermissionMiddleware::class . ':ver-saldos')->only('index');
    }

    public function index()
    {
        // Total de ingresos registrados
        $totalIngresos = Ingreso::sum('monto') ?? 0;

        // Total de egresos registrados
        $totalEgresos = Egreso::sum('monto') ?? 0;

        // Saldo total actualizado: suma de todos los saldos actuales de cuentas bancarias
        $saldoTotal = CuentaBancaria::sum('saldo_actual') ?? 0;

        // Total de cuentas por cobrar pendientes
        $totalPorCobrar = CuentasPorCobrar::sum('saldo_pendiente') ?? 0;

        // Total de cuentas por pagar pendientes
        $totalPorPagar = CuentasPorPagar::sum('saldo_pendiente') ?? 0;

        return view('saldos.index', compact(
            'totalIngresos',
            'totalEgresos',
            'saldoTotal',
            'totalPorCobrar',
            'totalPorPagar'
        ));
    }
}
