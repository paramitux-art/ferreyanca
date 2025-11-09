<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Presentacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;


class ProductoController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-productos|crear-productos|guardar-productos|editar-productos|actualizar-productos|eliminar-productos')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-productos')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-productos')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-productos')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-productos')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-productos')->only('destroy');
    }
    


    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        $marcas = Marca::all();
        $presentaciones = Presentacion::all();
        return view('productos.create', compact('categorias', 'marcas', 'presentaciones'));
    }

    public function store(Request $request)
{
    $request->validate([
        'codigo' => 'required|string|max:255|unique:productos,codigo',
        'nombre' => 'required|string|max:255',
        'marca_id' => 'required|exists:marcas,id',
        'presentacion_id' => 'required|exists:presentaciones,id',
        'categoria_id' => 'required|exists:categorias,id',
        'img_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $producto = new Producto();
    $producto->codigo = $request->codigo;  // 👈 Asegurar que se guarda el código
    $producto->nombre = $request->nombre;
    $producto->marca_id = $request->marca_id;
    $producto->presentacion_id = $request->presentacion_id;
    $producto->categoria_id = $request->categoria_id;

    // Guardar la imagen si se ha subido
    if ($request->hasFile('img_path')) {
        $path = $request->file('img_path')->store('productos', 'public');
        $producto->img_path = $path;
    }

    $producto->save();

    return redirect()->route('productos.index')->with('success', 'Producto agregado correctamente.');
}



    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        $marcas = Marca::all();
        $presentaciones = Presentacion::all();
        return view('productos.edit', compact('producto', 'categorias', 'marcas', 'presentaciones'));
    }

    public function update(Request $request, Producto $producto)
    {
        // Validación de los campos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'presentacion_id' => 'nullable|exists:presentaciones,id',
            'img_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validación de imagen
        ]);
    
        // Actualizamos los campos del producto
        $producto->update($request->except('img_path')); // Excluimos la imagen del update directo
    
        // Si hay una imagen nueva, la subimos
        if ($request->hasFile('img_path')) {
            // Eliminar la imagen anterior si existe
            if ($producto->img_path) {
                Storage::disk('public')->delete($producto->img_path);
            }
    
            // Guardar la nueva imagen
            $producto->img_path = $request->file('img_path')->store('productos', 'public');
            $producto->save(); // Guardamos el cambio de la imagen
        }
    
        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente');
    }

    public function destroy(string $id)
{
    $message = '';
    $producto = Producto::find($id);
    
    if ($producto) {
        // Si el producto está activo, lo "eliminamos" cambiando el estado
        if ($producto->estado == 1) {
            $producto->update(['estado' => 0]);
            $message = 'Producto marcado como inactivo';
        } else {
            // Si ya está "eliminado" (estado 0), lo restauramos
            $producto->update(['estado' => 1]);
            $message = 'Producto restaurado correctamente';
        }

        return redirect()->route('productos.index')->with('success', $message);
    }

    return redirect()->route('productos.index')->with('error', 'Producto no encontrado');
}

public function show($id)
{
    $producto = Producto::with('stocks')->findOrFail($id);
    return view('productos.show', compact('producto'));
}


    
}