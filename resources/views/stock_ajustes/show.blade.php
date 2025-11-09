@extends('template')

@section('title', 'Detalles del Ajuste de Stock')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@section('content')
    <h1>Detalles del Ajuste de Stock</h1>

    <p><strong>Producto:</strong> {{ $ajuste->producto->nombre }}</p>
    <p><strong>Tienda:</strong> {{ $ajuste->tienda->nombre }}</p>
    <p><strong>Cantidad Anterior:</strong> {{ $ajuste->cantidad_anterior }}</p>
    <p><strong>Cantidad Nueva:</strong> {{ $ajuste->cantidad_nueva }}</p>
    <p><strong>Descripción:</strong> {{ $ajuste->descripcion }}</p>
    <p><strong>Fecha:</strong> {{ $ajuste->created_at }}</p>

    <a href="{{ route('stock_ajustes.index') }}" class="btn btn-secondary">Volver</a>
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