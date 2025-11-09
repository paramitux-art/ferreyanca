<?php

namespace App\Http\Controllers;

use App\Models\Egreso;
use App\Models\CuentasPorPagar;
use App\Models\AbonosCpp;
use App\Models\Compra;
use App\Models\Tienda;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\DB;

class EgresoController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-egresos|crear-egresos|editar-egresos|eliminar-egresos')->only('index');
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-egreso')->only('show');
        $this->middleware(PermissionMiddleware::class . ':crear-egresos')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-egresos')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-egresos')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-egresos')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-egresos')->only('destroy');
    }

    public function index()
    {
        $egresos = Egreso::all();
        $totalEgresos = $egresos->sum('monto');
        $totalAbonos = AbonosCpp::sum('monto');
        $totalPagado = $totalEgresos + $totalAbonos;
        $totalCompras = Compra::sum('total');
        $totalPorPagar = $totalCompras - $totalPagado;

        return view('egresos.index', compact('egresos', 'totalEgresos', 'totalPorPagar', 'totalAbonos', 'totalPagado'));
    }

    public function create()
    {
        $tiendas = Tienda::all();
        $compras = Compra::all();
        return view('egresos.create', compact('tiendas', 'compras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'required|string',
            'concepto' => 'required|string',
            'monto' => 'required|numeric|min:0',
            'compra_id' => 'nullable|exists:compras,id',
        ]);

        DB::beginTransaction();
        try {
            $egreso = Egreso::create($request->only(['fecha','tipo','concepto','monto','compra_id']));

            $cuenta = CuentaBancaria::first();
            if ($cuenta) {
                $cuenta->decrement('saldo_actual', $request->monto);
                if ($request->tipo_pago ?? 'Efectivo' === 'Efectivo') $cuenta->decrement('saldo_efectivo', $request->monto);
                elseif (($request->tipo_pago ?? 'ACH') === 'ACH') $cuenta->decrement('saldo_ach', $request->monto);
                elseif (($request->tipo_pago ?? 'Yapy') === 'Yapy') $cuenta->decrement('saldo_yappy', $request->monto);
            }

            if ($egreso->compra_id) {
                $compra = Compra::find($egreso->compra_id);
                if ($compra) $compra->update(['egreso_id' => $egreso->id]);
            }

            DB::commit();
            return redirect()->route('egresos.index')->with('success','Egreso registrado correctamente');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors(['error'=>$th->getMessage()]);
        }
    }

    public function edit(Egreso $egreso)
    {
        $tiendas = Tienda::all();
        $compras = Compra::all();
        return view('egresos.edit', compact('egreso','tiendas','compras'));
    }

    public function update(Request $request, Egreso $egreso)
    {
        DB::beginTransaction();
        try {
            $cuenta = CuentaBancaria::first();
            if ($cuenta) {
                $cuenta->increment('saldo_actual', $egreso->monto);
                if (($egreso->tipo_pago ?? 'Efectivo') === 'Efectivo') $cuenta->increment('saldo_efectivo', $egreso->monto);
                elseif (($egreso->tipo_pago ?? 'ACH') === 'ACH') $cuenta->increment('saldo_ach', $egreso->monto);
                elseif (($egreso->tipo_pago ?? 'Yapy') === 'Yapy') $cuenta->increment('saldo_yappy', $egreso->monto);
            }

            $egreso->update($request->all());

            if ($cuenta) {
                $cuenta->decrement('saldo_actual', $request->monto);
                if (($request->tipo_pago ?? 'Efectivo') === 'Efectivo') $cuenta->decrement('saldo_efectivo', $request->monto);
                elseif (($request->tipo_pago ?? 'ACH') === 'ACH') $cuenta->decrement('saldo_ach', $request->monto);
                elseif (($request->tipo_pago ?? 'Yapy') === 'Yapy') $cuenta->decrement('saldo_yappy', $request->monto);
            }

            DB::commit();
            return redirect()->route('egresos.index')->with('success','Egreso actualizado correctamente');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors(['error'=>$th->getMessage()]);
        }
    }

    public function destroy(Egreso $egreso)
    {
        DB::beginTransaction();
        try {
            $cuenta = CuentaBancaria::first();
            if ($cuenta) {
                $cuenta->increment('saldo_actual', $egreso->monto);
                if (($egreso->tipo_pago ?? 'Efectivo') === 'Efectivo') $cuenta->increment('saldo_efectivo', $egreso->monto);
                elseif (($egreso->tipo_pago ?? 'ACH') === 'ACH') $cuenta->increment('saldo_ach', $egreso->monto);
                elseif (($egreso->tipo_pago ?? 'Yapy') === 'Yapy') $cuenta->increment('saldo_yappy', $egreso->monto);
            }

            $egreso->delete();
            DB::commit();
            return redirect()->route('egresos.index')->with('success','Egreso eliminado correctamente');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->withErrors(['error'=>$th->getMessage()]);
        }
    }
}
