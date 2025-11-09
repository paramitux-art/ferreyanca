@extends('template')

@section('title', 'Arqueo de Cajas')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Arqueo de Cajas</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Lista de Arqueos
                <a href="{{ route('arqueos.create') }}" class="btn btn-primary float-end">Nuevo Arqueo</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Tienda</th>
                            <th>Monto Inicial</th>
                            <th>Ingresos</th>
                            <th>Egresos</th>
                            <th>Saldo Final</th>
                            <th>Usuario</th>
                            <th>Fecha Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($arqueos as $arqueo)
                            <tr>
                                <td>{{ $arqueo->id }}</td>
                                <td>{{ $arqueo->fecha->format('d/m/Y') }}</td>
                                <td>{{ $arqueo->tienda->nombre }}</td>
                                <td>{{ number_format($arqueo->monto_inicial, 2) }}</td>
                                <td>{{ number_format($arqueo->ingresos, 2) }}</td>
                                <td>{{ number_format($arqueo->egresos, 2) }}</td>
                                <td>{{ number_format($arqueo->saldo_final, 2) }}</td>
                                <td>{{ $arqueo->user->name }}</td>
                                <td>{{ $arqueo->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No hay arqueos registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Aquí podrías añadir scripts para filtros o paginación si lo deseas -->
@endpush

@push('js')
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script> 

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script> 

    <!-- Page level plugins -->
     <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
     <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
@endpush