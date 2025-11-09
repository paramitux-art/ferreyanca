<?php

namespace App\Http\Controllers;

use App\Models\Presentacion;
use Illuminate\Http\Request;
use App\Http\Requests\UpdatePresentacioneRequest;
use Exception;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class PresentacionController extends Controller
{

    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-presentaciones|crear-presentaciones|guardar-presentaciones|editar-presentaciones|actualizar-presentaciones|eliminar-presentaciones')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-presentaciones')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-presentaciones')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-presentaciones')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-presentaciones')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-presentaciones')->only('destroy');
    }
    

    public function index()
    {
        $presentaciones = Presentacion::all();
        return view('presentaciones.index', compact('presentaciones'));
    }

    public function create()
    {
        return view('presentaciones.create');
    }

    public function store(Request $request)
    {
        Presentacion::create($request->all());
        return redirect()->route('presentaciones.index');
    }

    public function edit(Presentacion $presentacione)
{
    return view('presentaciones.edit', ['presentacion' => $presentacione]);
}



public function update(Request $request, Presentacion $presentacione)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
    ]);

    $presentacione->update($request->all());

    return redirect()->route('presentaciones.index')->with('success', 'Presentación actualizada correctamente.');
}



    public function destroy(Presentacion $presentacione)
    {
        $presentacione->delete();
        return redirect()->route('presentaciones.index');
    }
}