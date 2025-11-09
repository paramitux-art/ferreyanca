@extends('template')

@section('title', 'Movimientos Bancarios')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Movimientos Bancarios</h1>

    <a href="{{ route('movimientos_bancarios.create') }}" class="btn btn-primary mb-3">Nuevo Movimiento</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Banco</th>
                <th>Tipo</th>
                <th>Monto</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($movimientos as $movimiento)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($movimiento->fecha)->format('d/m/Y') }}</td>
                    <td>{{ $movimiento->cuenta->nombre_banco ?? '-' }}</td>
                    <td>{{ ucfirst($movimiento->tipo) }}</td>
                    <td>${{ number_format($movimiento->monto, 2) }}</td>
                    <td>{{ $movimiento->descripcion }}</td>
                    <td>
                        <form action="{{ route('movimientos_bancarios.destroy', $movimiento->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este movimiento?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<form action="{{ route('reportes.bancos.filtrado') }}" method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <label for="cuenta_id" class="form-label">Cuenta Bancaria</label>
        <select name="cuenta_id" id="cuenta_id" class="form-control">
            <option value="">Todas</option>
            @foreach($cuentas as $cuenta)
                <option value="{{ $cuenta->id }}" {{ request('cuenta_id') == $cuenta->id ? 'selected' : '' }}>
                    {{ $cuenta->nombre_banco }} - {{ $cuenta->numero_cuenta }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label for="tipo" class="form-label">Tipo</label>
        <select name="tipo" id="tipo" class="form-control">
            <option value="">Todos</option>
            <option value="ingreso" {{ request('tipo') == 'ingreso' ? 'selected' : '' }}>Ingreso</option>
            <option value="egreso" {{ request('tipo') == 'egreso' ? 'selected' : '' }}>Egreso</option>
        </select>
    </div>

    <div class="col-md-2">
        <label for="fecha_inicio" class="form-label">Desde</label>
        <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
    </div>

    <div class="col-md-2">
        <label for="fecha_fin" class="form-label">Hasta</label>
        <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">Filtrar</button>
        <a href="{{ route('reportes.bancos.pdf', request()->all()) }}" class="btn btn-danger me-2">Exportar PDF</a>
        <a href="{{ route('reportes.bancos.excel', request()->all()) }}" class="btn btn-success">Exportar Excel</a>
    </div>
</form>

@endsection
