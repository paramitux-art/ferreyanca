<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Spatie\Permission\Middleware\PermissionMiddleware;
use App\Models\Categoria;
use Illuminate\Http\Request;



class CategoriaController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-categoria|crear-categoria|editar-categoria|eliminar-categoria')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-categoria')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-categoria')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-categoria')->only('destroy');
    }


    public function index()
    {
        
        $categorias = Categoria::all();
        return view('categorias.index',['categorias'=> $categorias]);
    }

    public function create()

    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        Categoria::create($request->all());
        return redirect()->route('categorias.index');
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $categoria->update($request->all());
        return redirect()->route('categorias.index');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('categorias.index');
    }
}