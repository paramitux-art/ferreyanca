<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\StockMovimiento;
use App\Models\Producto;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class StockMovimientoController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-movimientos-stock')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-movimiento-stock')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-movimiento-stock')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-movimiento-stock')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-movimiento-stock')->only('show');
    }
    


    public function index(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'nullable|date_format:Y-m-d',
            'fecha_fin' => 'nullable|date_format:Y-m-d',
        ]);

        $movimientos = StockMovimiento::with('producto', 'tienda')
            ->when($request->fecha_inicio, function ($query, $fechaInicio) {
                return $query->where('created_at', '>=', $fechaInicio);
            })
            ->when($request->fecha_fin, function ($query, $fechaFin) {
                return $query->where('created_at', '<=', $fechaFin . ' 23:59:59');
            })
            ->when($request->tipo, function ($query, $tipo) {
                return $query->where('tipo', $tipo);
            })
            ->when($request->producto_id, function ($query, $productoId) {
                return $query->where('producto_id', $productoId);
            })
            ->when($request->tienda_id, function ($query, $tiendaId) {
                return $query->where('tienda_id', $tiendaId);
            })
            ->get();

        $productos = Producto::all();
        $tiendas = Tienda::all();

        return view('stock_movimientos.index', compact('movimientos', 'productos', 'tiendas', 'request'));

    }

    public function create()
    {
        $productos = Producto::all();
        $tiendas = Tienda::all();
        return view('stock_movimientos.create', compact('productos', 'tiendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tienda_id' => 'required|exists:tiendas,id',
            'cantidad' => 'required|numeric',
            'tipo' => 'required|in:entrada,salida,ajuste',
            'descripcion' => 'nullable|string',
        ]);

        $cantidad = $request->cantidad;
    if ($request->tipo === 'salida') {
        $cantidad = -$cantidad;
    }

    StockMovimiento::create([
        'producto_id' => $request->producto_id,
        'tienda_id' => $request->tienda_id,
        'cantidad' => $cantidad,
        'tipo' => $request->tipo,
        'descripcion' => $request->descripcion,
        'fecha_movimiento' => now(), // Añadir fecha_movimiento
    ]);

    // Actualizar el stock principal
    $stockExistente = Stock::where('producto_id', $request->producto_id)
        ->where('tienda_id', $request->tienda_id)
        ->first();

    if ($stockExistente) {
        $stockExistente->cantidad += $cantidad;
        $stockExistente->save();
    } else {
        Stock::create([
            'producto_id' => $request->producto_id,
            'tienda_id' => $request->tienda_id,
            'cantidad' => $cantidad,
        ]);
    }

    return redirect()->route('stock_movimientos.index');
}
}