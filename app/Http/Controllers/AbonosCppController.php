<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CuentasPorPagar;
use App\Models\AbonosCpp;
use App\Models\Egreso;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use App\Models\MovimientoBancario;
use Spatie\Permission\Middleware\PermissionMiddleware;

class AbonosCppController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-abonos-cpp|crear-abonos-cpp|ver-detalle-abono-cpp')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-abonos-cpp')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-abono-cpp')->only('show');
    }

    public function index()
    {
        $cuentas = CuentasPorPagar::with('compra.proveedor.persona', 'compra.egresos', 'abonos')
            ->where('saldo_pendiente', '>', 0)
            ->get();

        $totalAbonos = AbonosCpp::sum('monto');

        \Log::info('Cuentas cargadas', [
            'cuentas' => $cuentas->map(function ($cuenta) {
                return [
                    'id' => $cuenta->id,
                    'compra_id' => $cuenta->compra_id,
                    'monto_abonos' => $cuenta->abonos->sum('monto'),
                ];
            })->toArray(),
        ]);

        return view('abonoscpp.index', compact('cuentas', 'totalAbonos'));
    }

    public function create($compra_id)
{
    $compra = Compra::with('cuentasPorPagar')->findOrFail($compra_id);

    $cuenta = $compra->cuentasPorPagar->first(); // 🔹 IMPORTANTE
    if (!$cuenta) {
        return redirect()->route('compras.edit', $compra_id)
            ->with('error', 'Esta compra no tiene una cuenta por pagar asociada.');
    }

    $cuentas = CuentaBancaria::all();

    return view('abonoscpp.create', compact('compra', 'cuenta', 'cuentas'));
}


public function store(Request $request)
{
    $request->validate([
        'compra_id' => 'required|exists:compras,id',
        'monto' => 'required|numeric|min:0.01',
        'fecha' => 'required|date',
        'metodo_pago' => 'required|in:efectivo,transferencia,yapy,ach,deposito_efectivo,cheque,tarjeta',
        'notas' => 'nullable|string',
        'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
    ]);

    $compra = Compra::with('egresos', 'cuentasPorPagar')->findOrFail($request->compra_id);

    // Obtener la primera cuenta por pagar (si existe)
    $cuenta = $compra->cuentasPorPagar->first();

    // Crear cuenta por pagar si no existe
    if (!$cuenta) {
        $cuenta = CuentasPorPagar::create([
            'compra_id' => $compra->id,
            'proveedor_id' => $compra->proveedor_id,
            'monto_total' => $compra->total,
            'saldo_pendiente' => $compra->total,
        ]);
    }

    \DB::beginTransaction();
    try {
        // Registrar el abono
        $abono = AbonosCpp::create([
            'cuenta_por_pagar_id' => $cuenta->id,
            'monto' => $request->monto,
            'fecha' => $request->fecha,
            'metodo_pago' => $request->metodo_pago,
            'notas' => $request->notas ?? null,
            'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
        ]);

        // Registrar egreso asociado
        $egreso = Egreso::create([
            'fecha' => $request->fecha,
            'tipo' => 'abono',
            'concepto' => "Abono a cuenta por pagar para compra #{$compra->id}",
            'monto' => $request->monto,
            'compra_id' => $compra->id,
        ]);

        // Recalcular saldo pendiente de la cuenta por pagar
        $totalAbonos = $cuenta->abonos()->sum('monto'); // incluye el nuevo abono
        $totalEgresos = $compra->egresos()->sum('monto'); // todos los egresos asociados
        $nuevoSaldo = max($cuenta->monto_total - $totalAbonos, 0);
        $cuenta->update(['saldo_pendiente' => $nuevoSaldo]);

        // Actualizar saldo de la cuenta bancaria
        $cuentaBancaria = CuentaBancaria::find($request->cuenta_bancaria_id);
        if ($cuentaBancaria) {
            // Guardar saldos antes de la actualización para logging
            $saldoActualAntes = $cuentaBancaria->saldo_actual;
            $saldoEfectivoAntes = $cuentaBancaria->saldo_efectivo;
            $saldoAchAntes = $cuentaBancaria->saldo_ach;
            $saldoYappyAntes = $cuentaBancaria->saldo_yappy;

            // Restar el monto de saldo_actual para todos los métodos
            $cuentaBancaria->saldo_actual -= $request->monto;

            // Actualizar saldos específicos según el método de pago
            switch ($request->metodo_pago) {
                case 'efectivo':
                case 'deposito_efectivo':
                    $cuentaBancaria->saldo_efectivo -= $request->monto;
                    break;
                case 'ach':
                    $cuentaBancaria->saldo_ach -= $request->monto;
                    break;
                case 'yapy':
                    $cuentaBancaria->saldo_yappy -= $request->monto;
                    break;
                default: // cheque, tarjeta, transferencia
                    // No actualizar saldos específicos, solo saldo_actual
                    break;
            }

            $cuentaBancaria->save();

            // Registrar movimiento bancario
            MovimientoBancario::create([
                'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
                'tipo' => 'egreso',
                'monto' => $request->monto,
                'descripcion' => "Abono a cuenta por pagar para compra #{$compra->id} vía {$request->metodo_pago}",
                'fecha' => $request->fecha,
                'egreso_id' => $egreso->id,
            ]);

            // Log para rastrear cambios en la cuenta bancaria
            \Log::info('Cuenta bancaria actualizada', [
                'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
                'monto' => $request->monto,
                'metodo_pago' => $request->metodo_pago,
                'saldo_actual_antes' => $saldoActualAntes,
                'saldo_actual_despues' => $cuentaBancaria->saldo_actual,
                'saldo_efectivo_antes' => $saldoEfectivoAntes,
                'saldo_efectivo_despues' => $cuentaBancaria->saldo_efectivo,
                'saldo_ach_antes' => $saldoAchAntes,
                'saldo_ach_despues' => $cuentaBancaria->saldo_ach,
                'saldo_yappy_antes' => $saldoYappyAntes,
                'saldo_yappy_despues' => $cuentaBancaria->saldo_yappy,
            ]);
        }

        \DB::commit();

        \Log::info('Abono registrado y saldo actualizado', [
            'compra_id' => $compra->id,
            'total_compra' => $compra->total,
            'total_abonos' => $totalAbonos,
            'total_egresos' => $totalEgresos,
            'nuevo_saldo' => $nuevoSaldo,
        ]);

        return redirect()->route('abonoscpp.show', $cuenta->id)
                         ->with('success', 'Abono registrado exitosamente');

    } catch (\Exception $e) {
        \DB::rollBack();
        \Log::error('Error registrando abono: '.$e->getMessage());
        return back()->with('error', 'Ocurrió un error al registrar el abono')->withInput();
    }
}






    public function show($id)
    {
        $cuenta = CuentasPorPagar::with('compra.proveedor.persona', 'compra.egresos', 'abonos')->findOrFail($id);
        $abonos = $cuenta->abonos;
        $totalAbonos = $abonos->sum('monto');
        $totalEgresos = $cuenta->compra ? $cuenta->compra->egresos()->sum('monto') : 0;
        $totalPagado = $totalEgresos;
        $pagoInicial = $cuenta->compra && $cuenta->compra->egresos ? $cuenta->compra->egresos()->first() : null;

        \Log::info('Detalles de cuenta por pagar', [
            'cuenta_id' => $cuenta->id,
            'compra_id' => $cuenta->compra_id,
            'total_abonos_registrados' => $totalAbonos,
            'total_pagado_por_egresos' => $totalEgresos,
        ]);

        return view('abonoscpp.show', compact('cuenta', 'abonos', 'totalAbonos', 'totalPagado', 'pagoInicial'));
    }
}
