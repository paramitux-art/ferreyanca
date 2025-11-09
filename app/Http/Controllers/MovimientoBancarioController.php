<?php

namespace App\Http\Controllers;

use App\Models\MovimientoBancario;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;


class MovimientoBancarioController extends Controller
{
    public function index()
{
    $movimientos = MovimientoBancario::with('cuenta')->paginate(15);
    $cuentas = CuentaBancaria::all(); // <--- agregamos esta línea
    return view('movimientos_bancarios.index', compact('movimientos', 'cuentas'));
}


    public function create()
    {
        $cuentas = CuentaBancaria::all();
        return view('movimientos_bancarios.create', compact('cuentas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
        'tipo' => 'required|in:ingreso,egreso',
        'monto' => 'required|numeric|min:0',
        'descripcion' => 'nullable|string|max:255',
        'fecha' => 'required|date',
        'cuenta_destino_id' => 'nullable|exists:cuentas_bancarias,id',
    ]);

    DB::beginTransaction();

    try {
        // Registrar el movimiento
        $movimiento = MovimientoBancario::create([
            'cuenta_id' => $request->cuenta_bancaria_id, 
            'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
            'tipo' => $request->tipo,
            'monto' => $request->monto,
            'descripcion' => $request->descripcion,
            'fecha' => $request->fecha,
            'cuenta_destino_id' => $request->input('cuenta_destino_id', null),
        ]);

        $cuenta = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);

        // Si la cuenta no tiene movimientos previos, crear el saldo inicial
        if ($cuenta->movimientos()->count() === 0 && $movimiento->tipo === 'ingreso') {
            MovimientoBancario::create([
                'cuenta_id' => $cuenta->id,
                'tipo' => 'ingreso',
                'monto' => $cuenta->saldo_actual, // saldo inicial existente
                'descripcion' => 'Saldo inicial',
                'fecha' => now(),
            ]);
        }

        // Actualizar el saldo actual
        if ($movimiento->tipo === 'ingreso') {
            $cuenta->increment('saldo_actual', $movimiento->monto);
        } else {
            $cuenta->decrement('saldo_actual', $movimiento->monto);
        }

        DB::commit();
        return redirect()->route('movimientos_bancarios.index')->with('success', 'Movimiento registrado correctamente');
    } catch (\Throwable $th) {
        DB::rollBack();
        return back()->withErrors(['error' => $th->getMessage()]);
    }
}

    
    public function destroy(MovimientoBancario $movimiento)
    {
        $cuenta = $movimiento->cuenta;

        // Revertir el saldo según el tipo de movimiento
        if ($movimiento->tipo === 'ingreso') {
            $cuenta->saldo_actual -= $movimiento->monto;
        } elseif ($movimiento->tipo === 'egreso') {
            $cuenta->saldo_actual += $movimiento->monto;
        }

        $cuenta->save();
        $movimiento->delete();

        return redirect()->route('movimientos_bancarios.index')->with('success', 'Movimiento eliminado y saldo actualizado.');
    }
}
