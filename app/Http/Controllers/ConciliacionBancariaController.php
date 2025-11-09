<?php

namespace App\Http\Controllers;

use App\Models\ConciliacionBancaria;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ConciliacionesExport;
use Spatie\Permission\Middleware\PermissionMiddleware;


class ConciliacionBancariaController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-conciliaciones-bancarias|crear-conciliaciones-bancarias|eliminar-conciliaciones-bancarias')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-conciliaciones-bancarias')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-conciliaciones-bancarias')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':exportar-conciliaciones-bancarias')->only(['exportPdf', 'exportExcel', 'export']);
    }

    public function index()
    {
        $conciliaciones = ConciliacionBancaria::with('cuenta')->latest()->get();
        return view('conciliaciones.index', compact('conciliaciones'));
    }

    public function create()
    {
        $cuentas = CuentaBancaria::all();
        return view('conciliaciones.create', compact('cuentas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'fecha' => 'required|date',
            'saldo_libros' => 'required|numeric',
            'saldo_banco' => 'required|numeric',
            'observaciones' => 'nullable|string'
        ]);

        ConciliacionBancaria::create($request->all());

        return redirect()->route('conciliaciones.index')->with('success', 'Conciliación registrada.');
    }

    public function destroy(ConciliacionBancaria $conciliacion)
    {
        $conciliacion->delete();
        return redirect()->route('conciliaciones.index')->with('success', 'Conciliación eliminada.');
    }

    public function exportPdf()
    {
        $conciliaciones = ConciliacionBancaria::with('cuenta')->get();
        $pdf = Pdf::loadView('conciliaciones.pdf', compact('conciliaciones'));
        return $pdf->download('conciliaciones_bancarias.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new ConciliacionesExport, 'conciliaciones_bancarias.xlsx');
    }

    public function export()
    {
        return Excel::download(new ConciliacionesExport, 'conciliaciones.xlsx');
    }
}
