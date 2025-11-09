<?php

namespace App\Http\Controllers;

use App\Models\MovimientoBancario;
use App\Models\ConciliacionBancaria;
use App\Models\CuentaBancaria;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReporteBancoExport;
use App\Exports\MovimientosExport;

class ReporteBancoController extends Controller
{
    public function index()
    {
        $movimientos = MovimientoBancario::with('cuenta')->orderBy('created_at', 'desc')->get();
        $conciliaciones = ConciliacionBancaria::with('cuenta')->orderBy('created_at', 'desc')->get();
        $cuentas = CuentaBancaria::all();

        return view('reportes.banco.index', compact('movimientos', 'conciliaciones', 'cuentas'));
    }

    public function exportarPdf()
    {
        $movimientos = MovimientoBancario::with('cuenta')->orderBy('created_at', 'desc')->get();
        $conciliaciones = ConciliacionBancaria::with('cuenta')->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('reportes.banco.pdf', compact('movimientos', 'conciliaciones'));
        return $pdf->download('reporte_banco.pdf');
    }

    public function exportarExcel()
    {
        return Excel::download(new ReporteBancoExport, 'reporte_banco.xlsx');
    }

    public function filtrado(Request $request)
    {
        $query = MovimientoBancario::with('cuenta');

        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_bancaria_id', $request->cuenta_id);
        }
        

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('banco')) {
            $query->whereHas('cuenta', function ($q) use ($request) {
                $q->where('banco', 'like', '%' . $request->banco . '%');
            });
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        $movimientos = $query->orderBy('fecha', 'desc')->get();
        $cuentas = CuentaBancaria::all(); // 👈 Esto asegura que $cuentas esté definido

        return view('reportes.banco.filtrados', compact('movimientos', 'cuentas'));
    }

    public function exportarFiltradoPdf(Request $request)
    {
        $query = MovimientoBancario::with('cuenta');

        if ($request->filled('cuenta_id')) {
            $query->where('cuenta_id', $request->cuenta_id);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('banco')) {
            $query->whereHas('cuenta', function ($q) use ($request) {
                $q->where('banco', 'like', '%' . $request->banco . '%');
            });
        }

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha', '<=', $request->fecha_fin);
        }

        $movimientos = $query->orderBy('fecha', 'desc')->get();

        $pdf = Pdf::loadView('reportes.banco.filtrado_pdf', compact('movimientos'));
        return $pdf->download('movimientos_filtrados.pdf');
    }

    public function exportarFiltradoExcel(Request $request)
    {
        return Excel::download(new MovimientosExport($request), 'movimientos_filtrados.xlsx');
    }
}
