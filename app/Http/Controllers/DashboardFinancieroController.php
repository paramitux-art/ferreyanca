<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CuentaBancaria;
use App\Models\MovimientoBancario;
use Carbon\Carbon;

class DashboardFinancieroController extends Controller
{
    public function index()
    {
        // Total en bancos
        $totalSaldo = CuentaBancaria::sum('saldo_actual');

        // Últimos 5 movimientos
        $ultimosMovimientos = MovimientoBancario::with('cuenta')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Ingresos y egresos del mes actual
        $hoy = Carbon::now();
        $inicioMes = $hoy->copy()->startOfMonth();

        $ingresosMes = MovimientoBancario::where('tipo', 'ingreso')
            ->whereDate('fecha', '>=', $inicioMes)
            ->sum('monto');

        $egresosMes = MovimientoBancario::where('tipo', 'egreso')
            ->whereDate('fecha', '>=', $inicioMes)
            ->sum('monto');

        // Agrupado por banco para gráfica
        $porBanco = MovimientoBancario::selectRaw('cuenta_bancaria_id, tipo, SUM(monto) as total')
            ->whereDate('fecha', '>=', $inicioMes)
            ->groupBy('cuenta_bancaria_id', 'tipo')
            ->with('cuenta')
            ->get()
            ->groupBy('cuenta.nombre_banco');

        return view('dashboard.financiero', compact(
            'totalSaldo',
            'ultimosMovimientos',
            'ingresosMes',
            'egresosMes',
            'porBanco'
        ));
    }
}
