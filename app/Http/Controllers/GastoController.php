<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use App\Models\Egreso;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class GastoController extends Controller
{
    // Gastos
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-gastos|crear-gastos|guardar-gastos|editar-gastos|actualizar-gastos|eliminar-gastos')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-gastos')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-gastos')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-gastos')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-gastos')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-gastos')->only('destroy');
    }
    


    public function index()
    {
        $gastos = Gasto::with(['tienda', 'user'])->latest()->get();
        return view('gastos.index', compact('gastos'));
    }

    public function create()
    {
        $tiendas = Tienda::all();
        $tipos = ['alquiler', 'teléfono', 'internet', 'suministros', 'otros'];
        $metodos_pago = ['efectivo', 'tarjeta', 'transferencia'];
        return view('gastos.create', compact('tiendas', 'tipos', 'metodos_pago'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'tipo' => 'required|string',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'metodo_pago' => 'nullable|string',
            'numero_documento' => 'nullable|string|max:255',
            'tienda_id' => 'required|exists:tiendas,id',
            'estado' => 'nullable|string|in:pendiente,pagado',
        ]);

        // Crear el gasto
        $gasto = Gasto::create([
            'fecha' => $request->fecha,
            'tipo' => $request->tipo,
            'concepto' => $request->concepto,
            'monto' => $request->monto,
            'metodo_pago' => $request->metodo_pago,
            'numero_documento' => $request->numero_documento,
            'tienda_id' => $request->tienda_id,
            'user_id' => auth()->id(), // Será null por ahora
            'estado' => $request->estado ?? 'pagado',
        ]);

        // Crear el egreso correspondiente
        Egreso::create([
            'fecha' => $gasto->fecha,
            'tipo' => 'gasto', // Diferenciamos que viene de un gasto
            'concepto' => $gasto->concepto,
            'monto' => $gasto->monto,
            'compra_id' => null, // No aplica para gastos
        ]);

        return redirect()->route('gastos.index')->with('success', 'Gasto y egreso registrados correctamente');
    }
}