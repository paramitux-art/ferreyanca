@extends('template')

@section('title', 'Detalle de Ingreso No.'.$ingreso->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Detalle de Ingreso No. {{ $ingreso->id }}</h1>

        <div class="card mb-4">
            <div class="card-header">Información del Ingreso</div>
            <div class="card-body">
                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($ingreso->fecha)->format('d/m/Y') }}</p>
                <p><strong>Tipo:</strong> {{ ucfirst($ingreso->tipo) }}</p>
                <p><strong>Concepto:</strong> {{ $ingreso->concepto ?? 'Sin concepto' }}</p>
                <p><strong>Monto:</strong> ${{ number_format($ingreso->monto, 2) }}</p>

                @if ($ingreso->venta_id)
                    <p><strong>Venta ID:</strong> {{ $ingreso->venta_id }}</p>
                @else
                    <p><strong>Venta:</strong> No está asociado a una venta</p>
                @endif
            </div>
        </div>

        <a href="{{ route('ingresos.index') }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection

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