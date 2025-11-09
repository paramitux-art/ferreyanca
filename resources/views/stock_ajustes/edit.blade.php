@extends('template')

@section('title', 'Ajustar Stock')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4 text-center">Ajustar Stock</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Ajustar Stock</li>
    </ol>

    <div class="mb-4">
        <a href="{{ route('stock.create') }}">
            <button type="button" class="btn btn-warning">Añadir nuevo registro</button>
        </a>
    </div>

    <div class="container-fluid">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ajustar Stock</h6>
            </div>
            <form action="{{ route('stock_ajustes.update', $ajuste->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="producto_id">Producto</label>
            <select name="producto_id" id="producto_id" class="form-control">
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" {{ $ajuste->producto_id == $producto->id ? 'selected' : '' }}>{{ $producto->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tienda_id">Tienda</label>
            <select name="tienda_id" id="tienda_id" class="form-control">
                @foreach ($tiendas as $tienda)
                    <option value="{{ $tienda->id }}" {{ $ajuste->tienda_id == $tienda->id ? 'selected' : '' }}>{{ $tienda->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="cantidad_nueva">Nueva Cantidad</label>
            <input type="number" name="cantidad_nueva" id="cantidad_nueva" class="form-control" value="{{ $ajuste->cantidad_nueva }}">
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control">{{ $ajuste->descripcion }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Ajuste</button>
    </form>
            </div>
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