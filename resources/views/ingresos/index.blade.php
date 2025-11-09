@extends('template')

@section('content')
<div class="container">
    <h2>Listado de Ingresos</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('ingresos.create') }}" class="btn btn-primary mb-3">Registrar Ingreso</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Concepto</th>
                <th>Monto</th>
                <th>Método de Pago</th>
                <th>Cuenta Bancaria</th>
                <th>Venta Asociada</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingresos as $ingreso)
                <tr>
                    <td>{{ $ingreso->id }}</td>
                    <td>{{ $ingreso->fecha->format('d/m/Y H:i') }}</td>
                    <td>{{ $ingreso->concepto }}</td>
                    <td><strong>${{ number_format($ingreso->monto, 2) }}</strong></td>
                    <td>{{ ucfirst($ingreso->metodo_pago) }}</td>
                    <td>
                        @if($ingreso->cuentaBancaria)
                            {{ $ingreso->cuentaBancaria->nombre_banco }}
                            ({{ $ingreso->cuentaBancaria->numero_cuenta }})
                        @else
                            <em>No asignada</em>
                        @endif
                    </td>
                    <td>
                        @if($ingreso->venta)
                            Venta #{{ $ingreso->venta->id }} - Cliente: {{ $ingreso->venta->cliente->nombre ?? 'N/A' }}
                        @else
                            <em>No asociada</em>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No hay ingresos registrados</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
