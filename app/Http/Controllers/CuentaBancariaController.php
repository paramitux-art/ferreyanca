<?php

namespace App\Http\Controllers;

use App\Models\CuentaBancaria;
use App\Models\MovimientoBancario;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;

class CuentaBancariaController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-cuentas-bancarias|crear-cuentas-bancarias|editar-cuentas-bancarias')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-cuentas-bancarias')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-cuentas-bancarias')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-cuentas-bancarias')->only('destroy');
    }

    // Mostrar todas las cuentas con saldo actualizado
    public function index()
    {
        // Traer todas las cuentas y sus movimientos
        $cuentas = CuentaBancaria::with('movimientos')->get();

        return view('cuentas_bancarias.index', compact('cuentas'));
    }

    public function create()
    {
        return view('cuentas_bancarias.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nombre_banco'   => 'required|string|max:255',
        'numero_cuenta'  => 'required|string|max:50',
        'tipo_cuenta'    => 'required|string|max:50',
        'saldo_actual'   => 'required|numeric',
        'moneda'         => 'nullable|string|max:10',
        'metodo_pago'    => 'nullable|string|max:50',
    ]);

    // Crear la cuenta
    $cuenta = CuentaBancaria::create($request->all());

    // Registrar el saldo inicial como movimiento, solo si es mayor a 0
    if ($cuenta->saldo_actual > 0) {
        MovimientoBancario::create([
            'cuenta_bancaria_id' => $cuenta->id,
            'tipo'               => 'ingreso',
            'monto'              => $cuenta->saldo_actual,
            'descripcion'        => 'Saldo inicial',
            'fecha'              => now(),
        ]);
    }

    return redirect()->route('cuentas_bancarias.index')
        ->with('success', 'Cuenta creada correctamente.');
}


    public function edit(CuentaBancaria $cuentaBancaria)
    {
        return view('cuentas_bancarias.edit', ['cuenta' => $cuentaBancaria]);
    }

    public function update(Request $request, CuentaBancaria $cuentaBancaria)
    {
        $request->validate([
            'nombre_banco'   => 'required|string|max:255',
            'numero_cuenta'  => 'required|string|max:50',
            'tipo_cuenta'    => 'required|string|max:50',
            'saldo_actual'   => 'required|numeric',
            'moneda'         => 'nullable|string|max:10',
            'metodo_pago'    => 'nullable|string|max:50',
        ]);

        $cuentaBancaria->update($request->all());

        return redirect()->route('cuentas_bancarias.index')
            ->with('success', 'Cuenta actualizada correctamente.');
    }

    public function destroy(CuentaBancaria $cuentaBancaria)
    {
        $cuentaBancaria->delete();
        return redirect()->route('cuentas_bancarias.index')
            ->with('success', 'Cuenta eliminada correctamente.');
    }

    // Registrar un movimiento bancario (salida o entrada)
    public function registrarMovimiento(Request $request)
{
    $request->validate([
        'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
        'tipo'               => 'required|in:entrada,salida',
        'monto'              => 'required|numeric|min:0.01',
        'descripcion'        => 'nullable|string|max:255',
        'fecha'              => 'required|date',
    ]);

    $cuenta = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);

    // Crear el movimiento
    MovimientoBancario::create([
        'cuenta_bancaria_id' => $cuenta->id,
        'tipo'               => $request->tipo,
        'monto'              => $request->monto,
        'descripcion'        => $request->descripcion,
        'fecha'              => $request->fecha,
    ]);

    // Actualizar el saldo de la cuenta según el tipo
    if ($request->tipo === 'entrada') {
        $cuenta->saldo_actual += $request->monto;
    } elseif ($request->tipo === 'salida') {
        $cuenta->saldo_actual -= $request->monto;
        if ($cuenta->saldo_actual < 0) {
            $cuenta->saldo_actual = 0; // prevenir saldo negativo
        }
    }

    $cuenta->save();

    return redirect()->route('cuentas_bancarias.index')
        ->with('success', 'Movimiento registrado y saldo actualizado correctamente.');
}

}
