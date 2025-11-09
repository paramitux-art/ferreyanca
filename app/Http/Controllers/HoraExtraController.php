<?php

namespace App\Http\Controllers;

use App\Models\HoraExtra;
use App\Models\Empleado;
use App\Models\Egreso;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

class HoraExtraController extends Controller
{
    // Horas Extras
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-horas-extras|crear-horas-extras|guardar-horas-extras|editar-horas-extras|actualizar-horas-extras|eliminar-horas-extras')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-horas-extras')->only('create');
        $this->middleware(PermissionMiddleware::class . ':guardar-horas-extras')->only('store');
        $this->middleware(PermissionMiddleware::class . ':editar-horas-extras')->only('edit');
        $this->middleware(PermissionMiddleware::class . ':actualizar-horas-extras')->only('update');
        $this->middleware(PermissionMiddleware::class . ':eliminar-horas-extras')->only('destroy');
    }
    


    public function index()
    {
        $horas_extras = HoraExtra::with('empleado')->latest()->get();
        return view('horas_extras.index', compact('horas_extras'));
    }

    public function create()
    {
        $empleados = Empleado::where('estado', 'activo')->get();
        return view('horas_extras.create', compact('empleados'));
    }

    public function store(Request $request)
{
    $request->validate([
        'empleado_id' => 'required|exists:empleados,id',
        'fecha' => 'required|date',
        'horas' => 'required|numeric|min:0',
        'tarifa_hora_extra' => 'required|numeric|min:0',
    ]);

    $monto = $request->horas * $request->tarifa_hora_extra;

    $hora_extra = HoraExtra::create([
        'empleado_id' => $request->empleado_id,
        'fecha' => $request->fecha,
        'horas' => $request->horas,
        'tarifa_hora_extra' => $request->tarifa_hora_extra,
        'monto' => $monto,
    ]);

    $empleado = Empleado::find($request->empleado_id);
    Egreso::create([
        'fecha' => $hora_extra->fecha,
        'tipo' => 'hora_extra',
        'concepto' => "Horas extras de {$empleado->nombre} ({$request->fecha})",
        'monto' => $hora_extra->monto,
        'compra_id' => null,
    ]);

    return redirect()->route('horas_extras.index')->with('success', 'Horas extras registradas correctamente');
}
}