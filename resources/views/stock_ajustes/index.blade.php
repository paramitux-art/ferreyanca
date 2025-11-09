@extends('template')

@section('title', 'Historial de Ajustes de Stock')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4 text-center">Historial de Ajustes de Stock</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Historial de Ajustes de Stock</li>
    </ol>

    <div class="mb-4">
        <a href="{{ route('stock_ajustes.create') }}">
            <button type="button" class="btn btn-warning">Añadir nuevo registro</button>
        </a>
    </div>

    <div class="container-fluid">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Historial de Ajustes de Stock</h6>
            </div>
            <table class="table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Tienda</th>
                <th>Cantidad Anterior</th>
                <th>Cantidad Nueva</th>
                <th>Descripción</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ajustes as $ajuste)
                <tr>
                    <td>{{ $ajuste->producto->nombre }}</td>
                    <td>{{ $ajuste->tienda->nombre }}</td>
                    <td>{{ $ajuste->cantidad_anterior }}</td>
                    <td>{{ $ajuste->cantidad_nueva }}</td>
                    <td>{{ $ajuste->descripcion }}</td>
                    <td>{{ $ajuste->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
           
        </div>

    </div>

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