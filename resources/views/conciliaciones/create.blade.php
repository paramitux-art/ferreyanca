@extends('template')

@section('title', 'Nueva Conciliación Bancaria')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Registrar Conciliación Bancaria</h1>

    <form action="{{ route('conciliaciones.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="cuenta_bancaria_id" class="form-label">Cuenta Bancaria</label>
            <select name="cuenta_bancaria_id" class="form-control" required>
                <option value="">Seleccione una cuenta</option>
                @foreach ($cuentas as $cuenta)
                    <option value="{{ $cuenta->id }}">{{ $cuenta->nombre_banco }} - {{ $cuenta->numero_cuenta }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="saldo_libros" class="form-label">Saldo en Libros</label>
            <input type="number" step="0.01" name="saldo_libros" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="saldo_banco" class="form-label">Saldo en Banco</label>
            <input type="number" step="0.01" name="saldo_banco" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('conciliaciones.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
