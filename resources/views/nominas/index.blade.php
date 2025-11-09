@extends('template')

@section('title', 'Registro de Nóminas')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registro de Nóminas</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Lista de Nóminas
                <a href="{{ route('nominas.create') }}" class="btn btn-primary float-end">Nueva Nómina</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Empleado</th>
                            <th>Período</th>
                            <th>Salario Base</th>
                            <th>Horas Extras</th>
                            <th>Total Pagado</th>
                            <th>Tienda</th>
                            <th>Registrado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nominas as $nomina)
                            <tr>
                                <td>{{ $nomina->id }}</td>
                                <td>{{ $nomina->empleado->nombre }}</td>
                                <td>{{ $nomina->fecha_inicio?->format('d/m/Y') ?? 'N/A' }} - {{ $nomina->fecha_fin->format('d/m/Y') }}</td>
                                <td>{{ number_format($nomina->salario_base ?? 0, 2) }}</td>
                                <td>{{ number_format($nomina->horas_extras ?? 0, 2) }}</td>
                                <td>{{ number_format($nomina->total_pagado, 2) }}</td>
                                <td>{{ $nomina->tienda->nombre ?? 'N/A' }}</td>
                                <td>{{ $nomina->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No hay nóminas registradas</td>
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