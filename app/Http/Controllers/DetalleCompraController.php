<?php
namespace App\Http\Controllers;
use App\Models\DetalleCompra;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class DetalleCompraController extends Controller
{
    public function __construct()
{
    $this->middleware(PermissionMiddleware::class . ':ver-detalles-compra|crear-detalles-compra|editar-detalles-compra|eliminar-detalles-compra')->only('index');
    $this->middleware(PermissionMiddleware::class . ':ver-detalle-compra')->only('show');
    $this->middleware(PermissionMiddleware::class . ':crear-detalles-compra')->only('create');
    $this->middleware(PermissionMiddleware::class . ':guardar-detalles-compra')->only('store');
    $this->middleware(PermissionMiddleware::class . ':editar-detalles-compra')->only('edit');
    $this->middleware(PermissionMiddleware::class . ':actualizar-detalles-compra')->only('update');
    $this->middleware(PermissionMiddleware::class . ':eliminar-detalles-compra')->only('destroy');
}



    public function index()
    {
        $detalles = DetalleCompra::all();
        return view('detalle_compras.index', compact('detalles'));
    }
    public function create()
    {
        return view('detalle_compras.create');
    }
    public function store(Request $request)
    {
        DetalleCompra::create($request->all());
        return redirect()->route('detalle_compras.index');
    }
    public function show(DetalleCompra $detalle)
    {
        return view('detalle_compras.show', compact('detalle'));
    }
    public function edit(DetalleCompra $detalle)
    {
        return view('detalle_compras.edit', compact('detalle'));
    }
    public function update(Request $request, DetalleCompra $detalle)
    {
        $detalle->update($request->all());
        return redirect()->route('detalle_compras.index');
    }
    public function destroy(DetalleCompra $detalle)
    {
        $detalle->delete();
        return redirect()->route('detalle_compras.index');
    }
}