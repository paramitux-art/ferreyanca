<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\StockMovimiento;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class StockController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-stock')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-stock')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-stock')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-stock')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-stock')->only('show');
        $this->middleware(PermissionMiddleware::class . ':ajustar-stock')->only('ajustar');
    }
    
 

    function index(Request $request)
    {
        $productos = Producto::where('estado', 1) // Filtrar productos activos
            ->with('stocks.tienda') // Cargar stocks y la relación tienda
            ->when($request->producto_id, function ($query, $productoId) {
                return $query->where('id', $productoId);
            })
            ->when($request->tienda_id, function ($query, $tiendaId) {
                return $query->whereHas('stocks', function ($query) use ($tiendaId) {
                    $query->where('tienda_id', $tiendaId);
                });
            })
            ->get();

        $tiendas = Tienda::all();
        $productosList = Producto::where('estado', 1)->get(); // También filtrar aquí si se usa en filtros

        return view('stock.index', compact('productos', 'tiendas', 'productosList'));
    }

    // Resto de los métodos sin cambios
    public function create()
    {
        $productos = Producto::all();
        $tiendas = Tienda::all();
        return view('stock.create', compact('productos', 'tiendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tienda_id' => 'required|exists:tiendas,id',
            'cantidad' => 'required|numeric|min:1',
            'tipo' => 'required|in:entrada,salida',
        ]);

        $productoId = $request->producto_id;
        $tiendaId = $request->tienda_id;
        $cantidadTotal = $request->cantidad;
        $tipo = $request->tipo;

        $cantidadMovimiento = $cantidadTotal;
        if ($tipo === 'salida') {
            $cantidadMovimiento = -$cantidadTotal;
        }

        $stockExistente = Stock::where('producto_id', $productoId)
            ->where('tienda_id', $tiendaId)
            ->first();

        if ($stockExistente) {
            if ($tipo === 'salida') {
                $stockExistente->cantidad -= $cantidadTotal;
            } else {
                $stockExistente->cantidad += $cantidadTotal;
            }
            $stockExistente->save();
        } else {
            Stock::create([
                'producto_id' => $productoId,
                'tienda_id' => $tiendaId,
                'cantidad' => ($tipo === 'salida' ? -$cantidadTotal : $cantidadTotal),
            ]);
        }

        StockMovimiento::create([
            'producto_id' => $productoId,
            'tienda_id' => $tiendaId,
            'cantidad' => $cantidadMovimiento,
            'tipo' => $tipo,
            'descripcion' => 'Movimiento creado desde stock.create',
            'fecha_movimiento' => now(),
        ]);

        return redirect()->route('stock.index');
    }

    public function edit(Stock $stock)
    {
        $productos = Producto::all();
        return view('stock.edit', compact('stock', 'productos'));
    }

    public function update(Request $request, Stock $stock)
    {
        $stock->update($request->all());
        return redirect()->route('stock.index');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stock.index');
    }

    public function ajusteForm()
    {
        $productos = Producto::all();
        $tiendas = Tienda::all();
        return view('stock.ajuste', compact('productos', 'tiendas'));
    }

    public function ajuste(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tienda_id' => 'required|exists:tiendas,id',
            'cantidad' => 'required|numeric', // Puede ser positivo o negativo
            'descripcion' => 'nullable|string',
        ]);

        $stock = Stock::where('producto_id', $request->producto_id)
                      ->where('tienda_id', $request->tienda_id)
                      ->first();

        $tipo = $request->cantidad > 0 ? 'entrada' : 'salida';

        if ($stock) {
            $stock->cantidad += $request->cantidad;
            if ($stock->cantidad < 0) {
                return back()->withErrors(['cantidad' => 'El stock no puede ser negativo']);
            }
            $stock->save();
        } else {
            if ($request->cantidad < 0) {
                return back()->withErrors(['cantidad' => 'No hay stock para restar']);
            }
            $stock = Stock::create([
                'producto_id' => $request->producto_id,
                'tienda_id' => $request->tienda_id,
                'cantidad' => $request->cantidad,
            ]);
        }

        StockMovimiento::create([
            'producto_id' => $request->producto_id,
            'tienda_id' => $request->tienda_id,
            'cantidad' => abs($request->cantidad),
            'tipo' => $tipo,
            'descripcion' => $request->descripcion ?? 'Ajuste manual',
            'fecha_movimiento' => now(),
        ]);

        return redirect()->route('stock.index')->with('success', 'Ajuste realizado');
    }

    public function show(Producto $producto)
    {
        $producto->load('stocks.tienda', 'categoria', 'marca', 'presentacion');
        return view('stock.show', compact('producto'));
    }
}