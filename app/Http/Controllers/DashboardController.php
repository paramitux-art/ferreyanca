<?php

namespace App\Http\Controllers;

use App\Models\Ingreso;
use App\Models\Egreso;
use App\Models\CuentaBancaria;
use App\Models\CuentasPorCobrar;
use App\Models\CuentasPorPagar;
use App\Models\MovimientoBancario;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Solo usuarios con permiso 'ver-dashboard' pueden acceder
        $this->middleware(PermissionMiddleware::class . ':ver-dashboard')->only('financiero');
    }

    public function financiero()
    {
        // Totales acumulados del sistema (igual que SaldoController)
        $totalIngresos = Ingreso::sum('monto') ?? 0;
        $totalEgresos = Egreso::sum('monto') ?? 0;
        $saldoTotal = CuentaBancaria::sum('saldo_actual') ?? 0;
        $totalPorCobrar = CuentasPorCobrar::sum('saldo_pendiente') ?? 0;
        $totalPorPagar = CuentasPorPagar::sum('saldo_pendiente') ?? 0;

        // Últimos 10 movimientos bancarios
        $ultimosMovimientos = MovimientoBancario::with('cuenta')
            ->orderBy('fecha', 'desc')
            ->limit(10)
            ->get();

        // Datos para gráficos: nombres de bancos y sus saldos actuales
        $cuentas = CuentaBancaria::all();
        $bancosNombres = $cuentas->pluck('nombre_banco');
        $bancosSaldos = $cuentas->pluck('saldo_actual');

        // Enviar todo a la vista
        return view('dashboard.financiero', compact(
            'totalIngresos',
            'totalEgresos',
            'saldoTotal',
            'totalPorCobrar',
            'totalPorPagar',
            'ultimosMovimientos',
            'bancosNombres',
            'bancosSaldos'
        ));
    }
}
