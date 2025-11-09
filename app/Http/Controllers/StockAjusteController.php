<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\StockAjuste;
use App\Models\Producto;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;

class StockAjusteController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-stock')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-stock')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-stock')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-stock')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-stock')->only('show');
        $this->middleware(PermissionMiddleware::class . ':ajustar-stock')->only('adjust');
    }

    public function index()
    {
        $ajustes = StockAjuste::with(['producto', 'tienda'])->get();
        return view('stock_ajustes.index', compact('ajustes'));
    }

    public function create()
    {
        $productos = Producto::all();
        $tiendas = Tienda::all();
        return view('stock_ajustes.create', compact('productos', 'tiendas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'producto_id' => 'required|exists:productos,id',
        'tienda_id' => 'required|exists:tiendas,id',
        'cantidad_nueva' => 'required|numeric',
        'descripcion' => 'nullable|string',
    ]);

    // Buscar stock o crearlo con cantidad inicial 0
    $stock = Stock::firstOrCreate(
        [
            'producto_id' => $request->producto_id,
            'tienda_id' => $request->tienda_id,
        ],
        [
            'cantidad' => 0,
            'precio_venta' => 0.00, // puedes ajustarlo si tienes un valor por defecto
            'stock_minimo' => 10,   // valor por defecto de tu tabla
        ]
    );

    // Registrar el ajuste de stock
    StockAjuste::create([
        'producto_id' => $request->producto_id,
        'tienda_id' => $request->tienda_id,
        'cantidad_anterior' => $stock->cantidad,
        'cantidad_nueva' => $request->cantidad_nueva,
        'descripcion' => $request->descripcion,
        'fecha_movimiento' => now(),
    ]);

    // Actualizar la cantidad del stock real
    $stock->cantidad = $request->cantidad_nueva;
    $stock->save();

    return redirect()->route('stock_ajustes.index');
}

}
