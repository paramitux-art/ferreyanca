<?php

namespace App\Exports;

use App\Models\MovimientoBancario;
use App\Models\ConciliacionBancaria;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ReporteBancoExport implements FromView
{
    public function view(): View
    {
        return view('reportes.banco.excel', [
            'movimientos' => MovimientoBancario::with('cuenta')->latest()->get(),
            'conciliaciones' => ConciliacionBancaria::with('cuenta')->latest()->get(),
        ]);
    }
}
