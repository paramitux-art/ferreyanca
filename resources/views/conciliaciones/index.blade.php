@extends('template')

@section('title', 'Conciliaciones Bancarias')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Conciliaciones Bancarias</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('conciliaciones.create') }}" class="btn btn-primary">
            Nueva Conciliación
        </a>

        <div>
            <a href="{{ route('conciliaciones.export') }}" class="btn btn-success">
                Exportar Excel
            </a>
            <a href="{{ route('conciliaciones.pdf') }}" class="btn btn-danger">
                Exportar PDF
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Fecha</th>
                    <th>Banco</th>
                    <th>Saldo Libros</th>
                    <th>Saldo Banco</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($conciliaciones as $c)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') }}</td>
                        <td>{{ $c->cuenta->nombre_banco ?? '-' }}</td>
                        <td>${{ number_format($c->saldo_libros, 2) }}</td>
                        <td>${{ number_format($c->saldo_banco, 2) }}</td>
                        <td>{{ $c->observaciones }}</td>
                        <td>
                            <form action="{{ route('conciliaciones.destroy', $c) }}" method="POST" onsubmit="return confirm('¿Eliminar conciliación?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No hay conciliaciones registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
