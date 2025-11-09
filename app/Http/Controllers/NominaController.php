<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\Empleado;
use App\Models\Tienda;
use App\Models\HoraExtra;
use App\Models\Egreso;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class NominaController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-nominas|crear-nominas|guardar-nominas|editar-nominas|actualizar-nominas|eliminar-nominas')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-nominas')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-nominas')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-nominas')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-nominas')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-nominas')->only('destroy');
    }
    

    public function index()
    {
        $nominas = Nomina::with(['empleado', 'tienda'])->latest()->get();
        return view('nominas.index', compact('nominas'));
    }

    public function create()
    {
        $empleados = Empleado::where('estado', 'activo')->with('tienda')->get();
        $tiendas = Tienda::all();
        return view('nominas.create', compact('empleados', 'tiendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'empleado_id' => 'required|exists:empleados,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'tienda_id' => 'required|exists:tiendas,id',
        ]);

        $empleado = Empleado::findOrFail($request->empleado_id);

        // Depuración: Ver los datos enviados
        \Log::info('Datos recibidos:', $request->all());

        // Calcular días del período
        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);
        $diasPeriodo = $fechaInicio->diffInDays($fechaFin) + 1; // De inicio a fin, siempre positivo
        $diasMes = 30; // Asumimos 30 días por mes

        // Calcular salario base proporcional
        $salarioBaseMensual = $empleado->salario_base;
        $salarioBaseProporcional = ($salarioBaseMensual / $diasMes) * $diasPeriodo;

        // Obtener horas extras
        $horas_extras_query = HoraExtra::where('empleado_id', $empleado->id)
                                       ->whereBetween('fecha', [$request->fecha_inicio, $request->fecha_fin]);
        $horas_extras = $horas_extras_query->sum('monto') ?: 0;

        // Depuración
        \Log::info('Cálculo Nómina:', [
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'dias_periodo' => $diasPeriodo,
            'salario_base_mensual' => $salarioBaseMensual,
            'salario_base_proporcional' => $salarioBaseProporcional,
            'horas_extras' => $horas_extras
        ]);

        $total_pagado = $salarioBaseProporcional + $horas_extras;

        $nomina = Nomina::create([
            'empleado_id' => $request->empleado_id,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'salario_base' => $salarioBaseProporcional,
            'horas_extras' => $horas_extras,
            'total_pagado' => $total_pagado,
            'tienda_id' => $request->tienda_id,
            'user_id' => auth()->id(),
        ]);

        Egreso::create([
            'fecha' => $nomina->fecha_fin,
            'tipo' => 'nomina',
            'concepto' => "Nómina de {$empleado->nombre} ({$request->fecha_inicio} - {$request->fecha_fin})",
            'monto' => $nomina->total_pagado,
            'compra_id' => null,
        ]);

        return redirect()->route('nominas.index')->with('success', 'Nómina registrada correctamente');
    }

    public function getTiendaEmpleado(Request $request)
    {
        $request->validate(['empleado_id' => 'required|exists:empleados,id']);
        $empleado = Empleado::findOrFail($request->empleado_id);
        return response()->json(['tienda_id' => $empleado->tienda_id]);
    }
}