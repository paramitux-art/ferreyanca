<?php

namespace App\Http\Controllers;

use App\Models\CuentasPorPagar;
use App\Models\Proveedor;
use App\Models\Compra;
use App\Models\CuentaBancaria;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Http\Request;

class CuentasPorPagarController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-cuentas-pagar|crear-cuentas-pagar|editar-cuentas-pagar|eliminar-cuentas-pagar')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-cuentas-pagar')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-cuentas-pagar')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-cuentas-pagar')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-cuentas-pagar')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-cuentas-pagar')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':filtrar-cuentas-pagar')->only('filtrar');
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-cuenta-pagar')->only('show');
        $this->middleware(PermissionMiddleware::class . ':ver-abonos-cuenta-pagar')->only('verAbonos');
        $this->middleware(PermissionMiddleware::class . ':crear-abonos-cuenta-pagar')->only('crearAbono');
        $this->middleware(PermissionMiddleware::class . ':guardar-abonos-cuenta-pagar')->only('guardarAbono');
    }

    // Listar cuentas por pagar con filtros
    public function index(Request $request)
    {
        $query = CuentasPorPagar::with(['compra.proveedor.persona', 'abonos'])
            ->where('saldo_pendiente', '>', 0);

        // Filtro por fecha
        if ($request->filled('fecha_inicio')) {
            $query->whereHas('compra', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '>=', $request->fecha_inicio);
            });
        }
        if ($request->filled('fecha_fin')) {
            $query->whereHas('compra', function ($q) use ($request) {
                $q->whereDate('fecha_hora', '<=', $request->fecha_fin);
            });
        }

        // Filtro por proveedor
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        $cuentas = $query->get();
        $proveedores = Proveedor::all();
        $totalPendiente = $cuentas->sum('saldo_pendiente');

        return view('cuentaspp.index', compact('cuentas', 'proveedores', 'totalPendiente'));
    }

    // Formulario para crear cuenta por pagar
    public function create()
    {
        $proveedores = Proveedor::all();
        return view('abonoscpp.create', compact('proveedores'));
    }

    // Guardar cuenta por pagar
    public function store(Request $request)
    {
        CuentasPorPagar::create($request->all());
        return redirect()->route('abonoscpp.index');
    }

    // Editar cuenta por pagar
    public function edit(CuentasPorPagar $cuentasPorPagar)
    {
        $proveedores = Proveedor::all();
        return view('abonoscpp.edit', compact('cuentasPorPagar', 'proveedores'));
    }

    // Actualizar cuenta por pagar
    public function update(Request $request, CuentasPorPagar $cuentasPorPagar)
    {
        $cuentasPorPagar->update($request->all());
        return redirect()->route('abonoscpp.index');
    }

    // Eliminar cuenta por pagar
    public function destroy(CuentasPorPagar $cuentasPorPagar)
    {
        $cuentasPorPagar->delete();
        return redirect()->route('abonoscpp.index');
    }

    // Mostrar detalle de una cuenta por pagar
    public function show($id)
    {
        $cuenta = CuentasPorPagar::findOrFail($id);
        return view('cuentas_por_pagar.show', compact('cuenta'));
    }

    // Formulario para crear un abono
    public function crearAbono($compra_id)
    {
        $compra = Compra::findOrFail($compra_id);
        $cuenta = CuentasPorPagar::where('compra_id', $compra->id)->firstOrFail();
        $cuentas = CuentaBancaria::all();

        return view('abonoscpp.create', compact('compra', 'cuenta', 'cuentas'));
    }

    // Guardar abono
    public function guardarAbono(Request $request)
    {
        $request->validate([
            'cuenta_por_pagar_id' => 'required|exists:cuentas_por_pagar,id',
            'compra_id'           => 'required|exists:compras,id',
            'monto'               => 'required|numeric|min:0.01',
            'fecha'               => 'required|date',
            'metodo_pago'         => 'required|string',
            'cuenta_bancaria_id'  => 'nullable|exists:cuentas_bancarias,id'
        ]);

        $cuenta = CuentasPorPagar::findOrFail($request->cuenta_por_pagar_id);

        if($request->monto > $cuenta->saldo_pendiente){
            return back()->with('error', 'El monto del abono no puede superar el saldo pendiente.');
        }

        // Registrar el abono
        $cuenta->abonos()->create([
            'monto'               => $request->monto,
            'fecha'               => $request->fecha,
            'metodo_pago'         => $request->metodo_pago,
            'cuenta_bancaria_id'  => $request->cuenta_bancaria_id,
            'notas'               => $request->notas ?? null,
        ]);

        // Actualizar saldo pendiente
        $cuenta->saldo_pendiente -= $request->monto;
        $cuenta->save();

        // Descontar de la cuenta bancaria si aplica
        if(in_array($request->metodo_pago, ['yapy','ach']) && $request->cuenta_bancaria_id){
            $banco = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);
            $banco->saldo_actual -= $request->monto;
            if($banco->saldo_actual < 0) $banco->saldo_actual = 0;
            $banco->save();
        }

        return redirect()->route('abonoscpp.index')
                         ->with('success', 'Abono registrado correctamente y saldo actualizado.');
    }
}
