<?php

// app/Http/Controllers/ArqueoController.php
namespace App\Http\Controllers;
use App\Models\Arqueo;
use App\Models\Venta;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class ArqueoController extends Controller 
{
    public function __construct()
{
    $this->middleware(PermissionMiddleware::class . ':ver-arqueos|crear-arqueos|calcular-arqueo')->only('index');
    $this->middleware(PermissionMiddleware::class . ':crear-arqueos')->only(['create', 'store']);
    $this->middleware(PermissionMiddleware::class . ':calcular-arqueo')->only('calcular');
}


    public function index() {
        $arqueos = Arqueo::with(['user', 'tienda'])->latest()->get();
        return view('arqueos.index', compact('arqueos'));
    }

    public function create() {
        $tiendas = Tienda::all();
        return view('arqueos.create', compact('tiendas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'fecha' => 'required|date',
        'monto_inicial' => 'required|numeric|min:0',
        'tienda_id' => 'required',
        'egresos' => 'nullable|numeric|min:0',
    ]);

    if ($request->tienda_id === 'todas') {
        $ingresos = Venta::whereDate('fecha_hora', $request->fecha)->sum('monto_pagado');
        $egresos = \App\Models\Egreso::whereDate('fecha', $request->fecha)->sum('monto');
        $tienda_id = null; // O un valor especial para "todas"
    } else {
        $ingresos = Venta::where('tienda_id', $request->tienda_id)
                        ->whereDate('fecha_hora', $request->fecha)
                        ->sum('monto_pagado');
        $egresos = \App\Models\Egreso::whereHas('compra', function ($query) use ($request) {
                            $query->where('tienda_id', $request->tienda_id);
                        })
                        ->whereDate('fecha', $request->fecha)
                        ->sum('monto');
        $tienda_id = $request->tienda_id;
    }

    $saldo_final = $request->monto_inicial + $ingresos - ($request->egresos ?? 0);

    Arqueo::create([
        'fecha' => $request->fecha,
        'monto_inicial' => $request->monto_inicial,
        'ingresos' => $ingresos,
        'egresos' => $request->egresos ?? 0,
        'saldo_final' => $saldo_final,
        'user_id' => auth()->id(),
        'tienda_id' => $tienda_id,
    ]);

    return redirect()->route('arqueos.index')->with('success', 'Arqueo registrado');
}

public function calcularIngresos(Request $request)
{
    $request->validate([
        'fecha' => 'required|date',
        'tienda_id' => 'required', // Quitamos exists:tiendas,id para permitir "todas"
    ]);

    // Arqueo por tienda específica (si tienda_id no es "todas")
    $ingresos = $request->tienda_id === 'todas'
        ? Venta::whereDate('fecha_hora', $request->fecha)->sum('monto_pagado')
        : Venta::where('tienda_id', $request->tienda_id)
               ->whereDate('fecha_hora', $request->fecha)
               ->sum('monto_pagado');

    $egresos = $request->tienda_id === 'todas'
        ? \App\Models\Egreso::whereDate('fecha', $request->fecha)->sum('monto')
        : \App\Models\Egreso::whereHas('compra', function ($query) use ($request) {
                $query->where('tienda_id', $request->tienda_id);
            })
            ->whereDate('fecha', $request->fecha)
            ->sum('monto');

    // Arqueo general (todas las tiendas, siempre)
    $ingresosTotales = Venta::whereDate('fecha_hora', $request->fecha)
                           ->sum('monto_pagado');

    $egresosTotales = \App\Models\Egreso::whereDate('fecha', $request->fecha)
                                        ->sum('monto');

    // Depuración
    \Log::info('Calcular Ingresos', [
        'fecha' => $request->fecha,
        'tienda_id' => $request->tienda_id,
        'ingresos' => $ingresos,
        'egresos' => $egresos,
        'ingresos_totales' => $ingresosTotales,
        'egresos_totales' => $egresosTotales
    ]);

    return response()->json([
        'ingresos' => $ingresos,
        'egresos' => $egresos,
        'ingresos_totales' => $ingresosTotales,
        'egresos_totales' => $egresosTotales
    ]);
}
}