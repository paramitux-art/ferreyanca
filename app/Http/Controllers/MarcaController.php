<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class MarcaController extends Controller
{
    // Marcas
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-marcas|crear-marcas|guardar-marcas|editar-marcas|actualizar-marcas|eliminar-marcas')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-marcas')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-marcas')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-marcas')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-marcas')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-marcas')->only('destroy');
    }
    


    public function index()
    {
        $marcas = Marca::all();
        return view('marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('marcas.create');
    }

    public function store(Request $request)
    {
        Marca::create($request->all());
        return redirect()->route('marcas.index');
    }

    public function edit(Marca $marca)
    {
        return view('marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $marca->update($request->all());
        return redirect()->route('marcas.index');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();
        return redirect()->route('marcas.index');
    }
}