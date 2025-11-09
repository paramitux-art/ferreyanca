<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonaRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use App\Models\Documento;
use App\Models\Persona;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class ClienteController extends Controller
{

    public function __construct()
{
    $this->middleware(PermissionMiddleware::class . ':ver-cliente|crear-cliente|editar-cliente|eliminar-cliente')->only('index');
    $this->middleware(PermissionMiddleware::class . ':crear-cliente')->only(['create', 'store']);
    $this->middleware(PermissionMiddleware::class . ':editar-cliente')->only(['edit', 'update']);
    $this->middleware(PermissionMiddleware::class . ':eliminar-cliente')->only('destroy');
}

    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::with('persona.documento')->get();
        
        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $documentos = Documento::all();
        return view('clientes.create', compact('documentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePersonaRequest $request)
    {
        try {
            DB::beginTransaction();

            // Crear la persona con los datos validados
            $persona = Persona::create([
                'tipo_persona' => $request->tipo_persona,
                'razon_social' => $request->razon_social,
                'direccion' => $request->direccion,
                'documento_id' => $request->documento_id,
                'numero_documento' => $request->numero_documento,
                'estado' => 1, // Asumiendo que 'estado' es 1 por defecto
            ]);

            // Crear el cliente asociado
            $persona->cliente()->create([
                'persona_id' => $persona->id,
            ]);

            DB::commit();

            return redirect()->route('clientes.index')->with('success', 'Cliente registrado');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error al registrar cliente: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'No se pudo registrar el cliente: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        $cliente->load('persona.documento');
        $documentos = Documento::all();
        
        return view('clientes.edit', compact('cliente', 'documentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        try {
            DB::beginTransaction();

            Persona::where('id', $cliente->persona->id)
                ->update($request->validated());

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
        }

        return redirect()->route('clientes.index')->with('success', 'Cliente editado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $message = '';
        $persona = Persona::find($id);
        if ($persona->estado == 1) {
            Persona::where('id', $persona->id)
                ->update([
                    'estado' => 0
                ]);
            $message = 'Cliente eliminado';
        } else {
            Persona::where('id', $persona->id)
                ->update([
                    'estado' => 1
                ]);
            $message = 'Cliente restaurado';
        }

        return redirect()->route('clientes.index')->with('success', $message);
    }
}
