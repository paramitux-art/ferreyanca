@extends('template')

@section('title', 'Nuevo Movimiento Bancario')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Registrar Movimiento Bancario</h1>

    <form action="{{ route('movimientos_bancarios.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="cuenta_bancaria_id" class="form-label">Cuenta Bancaria</label>
            <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="form-control" required>
                <option value="">Seleccione una cuenta</option>
                @foreach ($cuentas as $cuenta)
                    <option value="{{ $cuenta->id }}">{{ $cuenta->nombre_banco }} - {{ $cuenta->numero_cuenta }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" name="fecha" id="fecha" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo de Movimiento</label>
            <select name="tipo" id="tipo" class="form-control" required>
                <option value="ingreso">Ingreso</option>
                <option value="egreso">Egreso</option>
                <option value="transferencia">Transferencia</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="monto" class="form-label">Monto</label>
            <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Registrar</button>
        <a href="{{ route('movimientos_bancarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
