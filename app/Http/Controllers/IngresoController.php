<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Ingreso;
use App\Models\CuentasPorCobrar;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Illuminate\Support\Facades\DB;

class IngresoController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-ingresos|crear-ingresos|guardar-ingresos|editar-ingresos|actualizar-ingresos|eliminar-ingresos')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-ingresos')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-ingresos')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-ingresos')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-ingresos')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-ingresos')->only('destroy');
    }

    public function index()
    {
        $ingresos = Ingreso::with('venta')->paginate(10);
        $totalIngresos = Ingreso::sum('monto'); 
        $totalPorCobrar = CuentasPorCobrar::sum('saldo_pendiente');

        return view('ingresos.index', compact('ingresos', 'totalIngresos', 'totalPorCobrar'));
    }

   public function create()
{
    $cuentas = \App\Models\CuentaBancaria::all();
    $ventas  = \App\Models\Venta::where('estado', 'pendiente')->get(); // opcional
    return view('ingresos.create', compact('cuentas', 'ventas'));
}


    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // 1️⃣ Guardar el ingreso
            $ingreso = Ingreso::create([
                'fecha'       => $request->fecha ?? now(),
                'tipo'        => $request->tipo ?? 'otro',
                'concepto'    => $request->concepto,
                'monto'       => $request->monto,
                'venta_id'    => $request->venta_id,
                'metodo_pago' => $request->metodo_pago,
            ]);

            // 2️⃣ Actualizar cuenta bancaria
            if ($request->filled('cuenta_bancaria_id')) {
                $cuenta = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);

                // Actualizar saldos según método de pago
                switch ($ingreso->metodo_pago) {
                    case 'Efectivo':
                        $cuenta->saldo_efectivo += $ingreso->monto;
                        break;
                    case 'ACH':
                        $cuenta->saldo_ach += $ingreso->monto;
                        break;
                    case 'Yappy':
                        $cuenta->saldo_yappy += $ingreso->monto;
                        break;
                    default:
                        $cuenta->saldo_actual += $ingreso->monto;
                        break;
                }

                $cuenta->saldo_actual += $ingreso->monto;
                $cuenta->save();

                // 3️⃣ Registrar movimiento bancario
                MovimientoBancario::create([
                    'cuenta_bancaria_id' => $cuenta->id,
                    'fecha'              => $ingreso->fecha,
                    'tipo'               => 'ingreso',
                    'monto'              => $ingreso->monto,
                    'detalle'            => $ingreso->concepto,
                    'ingreso_id'         => $ingreso->id,
                ]);
            }

            // 4️⃣ Si es ingreso por venta a crédito → actualizar cuentas por cobrar
            if ($request->venta_id) {
                $venta = Venta::find($request->venta_id);

                if ($venta && $venta->tipo_pago === 'credito') {
                    $cxc = CuentasPorCobrar::where('venta_id', $venta->id)->first();
                    if ($cxc) {
                        $nuevoSaldo = $cxc->saldo_pendiente - $ingreso->monto;
                        $cxc->update([
                            'saldo_pendiente' => max(0, $nuevoSaldo),
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Ingreso registrado correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Error al registrar ingreso: " . $e->getMessage());
            return redirect()->back()->with('error', 'Error al registrar ingreso.');
        }
    }
    

    public function update(Request $request, $id)
    {
        $ingreso = Ingreso::findOrFail($id);

        $metodoPago = match (strtolower((string)$request->metodo_pago)) {
            'efectivo' => 'Efectivo',
            'ach' => 'ACH',
            'yapy', 'yappy' => 'Yapy',
            default => (string)$request->metodo_pago,
        };
        $request->merge(['metodo_pago' => $metodoPago]);

        $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'required|in:venta,abono,servicio,otros',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'venta_id' => 'nullable|exists:ventas,id',
            'metodo_pago' => 'required|in:Efectivo,ACH,Yapy',
        ]);

        DB::beginTransaction();
        try {
            $cuenta = CuentaBancaria::first();

            // Restar monto anterior
            $cuenta->decrement('saldo_actual', $ingreso->monto);
            if ($ingreso->metodo_pago === 'Efectivo') $cuenta->decrement('saldo_efectivo', $ingreso->monto);
            elseif ($ingreso->metodo_pago === 'ACH') $cuenta->decrement('saldo_ach', $ingreso->monto);
            elseif ($ingreso->metodo_pago === 'Yapy') $cuenta->decrement('saldo_yappy', $ingreso->monto);

            // Actualizar ingreso
            $ingreso->update($request->all());

            // Sumar nuevo monto
            $cuenta->increment('saldo_actual', $request->monto);
            if ($request->metodo_pago === 'Efectivo') $cuenta->increment('saldo_efectivo', $request->monto);
            elseif ($request->metodo_pago === 'ACH') $cuenta->increment('saldo_ach', $request->monto);
            elseif ($request->metodo_pago === 'Yapy') $cuenta->increment('saldo_yappy', $request->monto);

            // Actualizar venta y cuentas por cobrar
            if ($request->venta_id) {
                $venta = Venta::findOrFail($request->venta_id);
                $venta->update(['monto_pagado' => $venta->monto_pagado + $request->monto]);

                $cuentaPC = CuentasPorCobrar::where('venta_id', $venta->id)->first();
                if ($cuentaPC) $cuentaPC->update(['saldo_pendiente' => $venta->total - $venta->monto_pagado]);
            }

            DB::commit();
            return redirect()->route('ingresos.index')->with('success', 'Ingreso actualizado correctamente');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors(['error' => $th->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $ingreso = Ingreso::findOrFail($id);

        DB::beginTransaction();
        try {
            $cuenta = CuentaBancaria::first();

            $cuenta->decrement('saldo_actual', $ingreso->monto);
            if ($ingreso->metodo_pago === 'Efectivo') $cuenta->decrement('saldo_efectivo', $ingreso->monto);
            elseif ($ingreso->metodo_pago === 'ACH') $cuenta->decrement('saldo_ach', $ingreso->monto);
            elseif ($ingreso->metodo_pago === 'Yapy') $cuenta->decrement('saldo_yappy', $ingreso->monto);

            if ($ingreso->venta_id) {
                $venta = Venta::find($ingreso->venta_id);
                if ($venta) {
                    $venta->update(['monto_pagado' => $venta->monto_pagado - $ingreso->monto]);
                    $cuentaPC = CuentasPorCobrar::where('venta_id', $venta->id)->first();
                    if ($cuentaPC) $cuentaPC->update(['saldo_pendiente' => $venta->total - $venta->monto_pagado]);
                }
            }

            $ingreso->delete();
            DB::commit();

            return redirect()->route('ingresos.index')->with('success', 'Ingreso eliminado correctamente');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors(['error' => $th->getMessage()]);
        }
        
    }

    
}
