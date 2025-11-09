<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class EmpleadoController extends Controller
{
    // Empleados
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-empleados|crear-empleados|editar-empleados|eliminar-empleados')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-empleados')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-empleados')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-empleados')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-empleados')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-empleados')->only('destroy');
    }
    

    public function index()
    {
        $empleados = Empleado::with('tienda')->latest()->get();
        return view('empleados.index', compact('empleados'));
    }

    public function create()
    {
        $tiendas = Tienda::all();
        return view('empleados.create', compact('tiendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cedula' => 'required|string|max:20|unique:empleados,cedula',
            'cargo' => 'required|string|max:255',
            'salario_base' => 'required|numeric|min:0',
            'tienda_id' => 'required|exists:tiendas,id',
            'fecha_contratacion' => 'required|date',
        ]);

        Empleado::create($request->all());

        return redirect()->route('empleados.index')->with('success', 'Empleado registrado correctamente');
    }

    public function edit($id)
{
    $empleado = Empleado::findOrFail($id);
    $tiendas = Tienda::all();
    return view('empleados.edit', compact('empleado', 'tiendas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'cedula' => 'required|string|max:50',
        'cargo' => 'required|string|max:100',
        'salario_base' => 'required|numeric',
        'tienda_id' => 'required|exists:tiendas,id',
        'fecha_contratacion' => 'required|date',
        'estado' => 'required|in:Activo,Inactivo',
    ]);

    $empleado = Empleado::findOrFail($id);
    $empleado->update($request->all());

    return redirect()->route('empleados.index')->with('success', 'Empleado actualizado correctamente.');
}

public function inhabilitar($id)
{
    $empleado = Empleado::findOrFail($id);
    $empleado->estado = 'Inactivo';
    $empleado->save();

    return redirect()->route('empleados.index')->with('success', 'Empleado inhabilitado correctamente.');
}


    // Rehabilitar un empleado
    public function rehabilitar($id)
    {
        $empleado = Empleado::findOrFail($id);
        $empleado->estado = 'Activo';
        $empleado->save();

        return redirect()->route('empleados.index')
                         ->with('success', 'Empleado activado correctamente.');
    }

}