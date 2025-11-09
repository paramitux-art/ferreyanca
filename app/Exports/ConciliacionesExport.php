<?php

namespace App\Exports;

use App\Models\ConciliacionBancaria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ConciliacionesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ConciliacionBancaria::with('cuenta')->get()->map(function ($c) {
            return [
                'Fecha' => $c->fecha,
                'Banco' => $c->cuenta->nombre_banco ?? '-',
                'Número de Cuenta' => $c->cuenta->numero_cuenta ?? '-',
                'Saldo Libros' => $c->saldo_libros,
                'Saldo Banco' => $c->saldo_banco,
                'Observaciones' => $c->observaciones
            ];
        });
    }

    public function headings(): array
    {
        return ['Fecha', 'Banco', 'Número de Cuenta', 'Saldo Libros', 'Saldo Banco', 'Observaciones'];
    }
}
