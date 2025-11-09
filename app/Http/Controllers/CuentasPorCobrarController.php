<?php

namespace App\Http\Controllers;

use App\Models\CuentasPorCobrar;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class CuentasPorCobrarController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-cuentas-cobrar|crear-cuentas-cobrar|editar-cuentas-cobrar|eliminar-cuentas-cobrar')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-cuentas-cobrar')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-cuentas-cobrar')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-cuentas-cobrar')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-cuentas-cobrar')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-cuentas-cobrar')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':filtrar-cuentas-cobrar')->only('filtrar');
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-cuenta-cobrar')->only('show');
    }
    



    public function index(Request $request)
    {
        $query = CuentasPorCobrar::query();

        $query->where('saldo_pendiente', '>', 0);

        // Filtros por fechas (basado en fecha_hora de la venta)
        if ($request->filled('fecha_inicio')) {
            $query->whereHas('venta', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '>=', $request->fecha_inicio);
            });
        }
        if ($request->filled('fecha_fin')) {
            $query->whereHas('venta', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '<=', $request->fecha_fin);
            });
        }

        // Filtro por cliente
        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        $cuentasPorCobrar = $query->with(['venta', 'cliente.persona'])->get();
        $totalPendiente = $cuentasPorCobrar->sum('saldo_pendiente');
        $clientes = Cliente::all(); // Para el filtro de clientes

        return view('cuentaspc.index', compact('cuentasPorCobrar', 'totalPendiente', 'clientes'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('cuentaspc.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        CuentasPorCobrar::create($request->all());
        return redirect()->route('cuentaspc.index');
    }

    public function edit(CuentasPorCobrar $cuentaPorCobrar)
    {
        $clientes = Cliente::all();
        return view('cuentaspc.edit', compact('cuentaPorCobrar', 'clientes'));
    }

    public function update(Request $request, CuentasPorCobrar $cuentaPorCobrar)
    {
        $cuentaPorCobrar->update($request->all());
        return redirect()->route('cuentaspc.index');
    }

    public function destroy(CuentasPorCobrar $cuentaPorCobrar)
    {
        $cuentaPorCobrar->delete();
        return redirect()->route('cuentaspc.index');
    }
}