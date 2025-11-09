<?php

namespace App\Exports;

use App\Models\MovimientoBancario;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class MovimientosExport implements FromView
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function view(): View
{
    $query = MovimientoBancario::with('cuentaBancaria');


    if ($this->request->filled('cuenta_id')) {
        $query->where('cuenta_bancaria_id', $this->request->cuenta_id);
    }

    if ($this->request->filled('tipo')) {
        $query->where('tipo', $this->request->tipo);
    }

    if ($this->request->filled('fecha_inicio')) {
        $query->whereDate('fecha', '>=', $this->request->fecha_inicio);
    }

    if ($this->request->filled('fecha_fin')) {
        $query->whereDate('fecha', '<=', $this->request->fecha_fin);
    }

    $movimientos = $query->get();

    // 👇 AÑADE ESTA LÍNEA PARA VER SI CARGA LAS CUENTAS
    dd($movimientos->pluck('cuenta'));

    return view('reportes.movimientos_excel', compact('movimientos'));
}

}
