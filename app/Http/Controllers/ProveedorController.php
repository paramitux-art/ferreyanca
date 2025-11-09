<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonaRequest;
use App\Http\Requests\UpdateProveedorRequest;
use App\Models\Documento;
use App\Models\Persona;
use App\Models\Proveedor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class ProveedorController extends Controller
{

    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-proveedores|crear-proveedores|guardar-proveedores|editar-proveedores|actualizar-proveedores|eliminar-proveedores')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-proveedores')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-proveedores')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-proveedores')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-proveedores')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-proveedores')->only('destroy');
    }
    



    public function index()
    {
        $proveedores = Proveedor::with('persona.documento')->get();
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        $documentos = Documento::all();
        return view('proveedores.create', compact('documentos'));
    }

    public function store(StorePersonaRequest $request)
{
    try {
        DB::beginTransaction();

        \Log::info('Datos enviados:', $request->all());
        \Log::info('Datos validados:', $request->validated());

        $persona = Persona::create($request->validated());

        $persona->proveedor()->create([
            'persona_id' => $persona->id
        ]);

        DB::commit();
    } catch (Exception $e) {
        DB::rollBack();
        \Log::error('Error al registrar proveedor: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error al registrar proveedor: ' . $e->getMessage())->withInput();
    }

    return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado');
}

    public function edit(Proveedor $proveedor)
{
    $persona = Persona::find($proveedor->persona_id);
    //dd($persona); // Verifica si la persona se encuentra directamente
    $proveedor->load('persona.documento');
    $documentos = Documento::all();
    return view('proveedores.edit', compact('proveedor', 'documentos'));
}

    public function update(UpdateProveedorRequest $request, Proveedor $proveedor)
    {
        
        try {
            DB::beginTransaction();

            Persona::where('id', $proveedor->persona->id)
                ->update($request->validated());

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('proveedores.index')->with('success', 'Proveedor editado');
    }

    public function destroy(string $id)
    {
        $message = '';
        $persona = Persona::find($id);
        if ($persona->estado == 1) {
            Persona::where('id', $persona->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Proveedor eliminado';
        } else {
            Persona::where('id', $persona->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Proveedor restaurado';
        }

        return redirect()->route('proveedores.index')->with('success', $message);
    }
}