@extends('template')

@section('content')
<div class="container">
    <h2>Registrar Ingreso</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('ingresos.store') }}" method="POST">
        @csrf

        <!-- Fecha -->
        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="datetime-local" name="fecha" id="fecha" 
                   class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
        </div>

        <!-- Concepto -->
        <div class="mb-3">
            <label for="concepto" class="form-label">Concepto</label>
            <input type="text" name="concepto" id="concepto" class="form-control" required>
        </div>

        <!-- Monto -->
        <div class="mb-3">
            <label for="monto" class="form-label">Monto</label>
            <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
        </div>

        <!-- Método de pago -->
        <div class="mb-3">
            <label for="metodo_pago" class="form-label">Método de Pago</label>
            <select name="metodo_pago" id="metodo_pago" class="form-control" required>
                <option value="Efectivo">Efectivo</option>
                <option value="ACH">ACH</option>
                <option value="Yappy">Yappy</option>
            </select>
        </div>

        <!-- Selección de cuenta bancaria -->
        <div class="mb-3">
            <label for="cuenta_bancaria_id" class="form-label">Cuenta Bancaria</label>
            <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="form-control" required>
                <option value="">-- Seleccionar Cuenta --</option>
                @foreach($cuentas as $cuenta)
                    <option value="{{ $cuenta->id }}">
                        {{ $cuenta->nombre_banco }} - {{ $cuenta->numero_cuenta }} (Saldo: ${{ number_format($cuenta->saldo_actual, 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Relación con Venta (opcional) -->
        <div class="mb-3">
            <label for="venta_id" class="form-label">Venta asociada (opcional)</label>
            <select name="venta_id" id="venta_id" class="form-control">
                <option value="">-- Ninguna --</option>
                @foreach($ventas as $venta)
                    <option value="{{ $venta->id }}">
                        Venta #{{ $venta->id }} - Cliente: {{ $venta->cliente->nombre ?? 'N/A' }} - Total: ${{ number_format($venta->total, 2) }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection
