<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbonosCpc;
use App\Models\CuentasPorCobrar;
use App\Models\Venta;
use App\Models\CuentaBancaria;
use App\Models\Ingreso;
use DB;
use Spatie\Permission\Middleware\PermissionMiddleware;

class AbonosCpcController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-abonos|crear-abonos|ver-detalle-abono')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-abonos')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-abono')->only('show');
    }

    public function index()
    {
        $abonos = AbonosCpc::with(['cuentaPorCobrar.venta.cliente'])->get();
        return view('abonoscpc.index', compact('abonos'));
    }

    public function create($venta_id)
{
    $venta = Venta::findOrFail($venta_id);
    $cuentaPorCobrar = CuentasPorCobrar::where('venta_id', $venta_id)->first();

    if (!$cuentaPorCobrar) {
        return back()->withErrors(['error' => 'No existe cuenta por cobrar para esta venta.']);
    }

    // Calcular saldo pendiente desde la venta (SIEMPRE correcto)
    $saldoPendiente = round($venta->total - $venta->monto_pagado, 2);

    $cuentas = CuentaBancaria::all();

    return view('abonoscpc.create', compact('venta', 'cuentaPorCobrar', 'cuentas', 'saldoPendiente'));
}

    public function store(Request $request)
{
    $request->validate([
        'venta_id' => 'required|exists:ventas,id',
        'cuenta_por_cobrar_id' => 'required|exists:cuentas_por_cobrar,id',
        'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
        'monto' => 'required|numeric|min:0.01',
        'fecha' => 'required|date',
        'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia',
        'notas' => 'nullable|string|max:255',
    ]);

    DB::beginTransaction();
    try {
        $cuentaPorCobrar = CuentasPorCobrar::findOrFail($request->cuenta_por_cobrar_id);
        $cuentaBancaria = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);
        $monto = $request->monto;

        if ($monto > $cuentaPorCobrar->saldo_pendiente) {
            return back()->withErrors(['monto' => 'El monto del abono no puede exceder el saldo pendiente.']);
        }

        // Crear el abono
        $abono = AbonosCpc::create([
            'cuenta_por_cobrar_id' => $cuentaPorCobrar->id,
            'monto' => $monto,
            'fecha' => $request->fecha,
            'metodo_pago' => $request->metodo_pago,
            'notas' => $request->notas,
        ]);

        // Actualizar saldo pendiente de la cuenta por cobrar
        $cuentaPorCobrar->saldo_pendiente -= $monto;
        $cuentaPorCobrar->save();

        // Actualizar monto_pagado en la venta
        $venta = $cuentaPorCobrar->venta;
        $venta->monto_pagado += $monto;
        $venta->save();

        // Sincronizar saldo pendiente (SIEMPRE correcto)
        $cuentaPorCobrar->saldo_pendiente = round($venta->total - $venta->monto_pagado, 2);
        $cuentaPorCobrar->save();

        // === NUEVO: REGISTRAR COMO INGRESO EN LA TABLA `ingresos` ===
        Ingreso::create([
            'fecha'       => $request->fecha,
            'tipo'        => 'abono',
            'concepto'    => 'Abono Venta #' . $venta->id,
            'monto'       => $monto,
            'venta_id'    => $venta->id,
            'metodo_pago' => ucfirst($request->metodo_pago), // Efectivo, Tarjeta, Transferencia
        ]);

        // Actualizar saldo de la cuenta bancaria según el método de pago
        switch ($request->metodo_pago) {
            case 'efectivo':
                $cuentaBancaria->increment('saldo_efectivo', $monto);
                break;
            case 'tarjeta':
            case 'transferencia':
                $cuentaBancaria->increment('saldo_ach', $monto);
                break;
        }
        $cuentaBancaria->increment('saldo_actual', $monto);
        $cuentaBancaria->save();

        DB::commit();
        return redirect()->route('abonoscpc.show', $abono->id)
            ->with('success', 'Abono registrado correctamente.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->withErrors(['error' => 'Error al registrar el abono: ' . $e->getMessage()]);
    }
}

    public function show($id)
    {
        $abono = AbonosCpc::with('cuentaPorCobrar.venta.detalles.producto')->findOrFail($id);
        return view('abonoscpc.show', compact('abono'));
    }
}
