@extends('template')

@section('title', 'Reporte de Movimientos Bancarios Filtrado')

@section('content')
    <div class="container">
        <h1>Resultados del Reporte Filtrado</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cuenta</th>
                    <th>Tipo</th>
                    <th>Monto</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movimientos as $movimiento)
                    <tr>
                        <td>{{ $movimiento->fecha }}</td>
                        <td>{{ $movimiento->cuenta->nombre ?? '-' }}</td>
                        <td>{{ ucfirst($movimiento->tipo) }}</td>
                        <td>{{ number_format($movimiento->monto, 2) }}</td>
                        <td>{{ $movimiento->descripcion }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
