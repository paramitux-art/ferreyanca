@extends('template')

@section('title', 'stock')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4 text-center">Ajuste</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Ajuste</li>
    </ol>

    <div class="mb-4">
        <a href="{{route('stock.create')}}">
            <button type="button" class="btn btn-warning">Añadir nuevo registro</button></a>
    </div>

    <div class="container-fluid">

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tabla Ajuste</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <h1>Ajustar Stock</h1>
        <form action="{{route('stock.create')}}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="producto_id" class="form-label">Producto</label>
                        <select name="producto_id" id="producto_id" class="form-control" required>
                            <option value="">Seleccione un producto</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tienda_id" class="form-label">Tienda</label>
                        <select name="tienda_id" id="tienda_id" class="form-control" required>
                            <option value="">Seleccione una tienda</option>
                            @foreach ($tiendas as $tienda)
                                <option value="{{ $tienda->id }}">{{ $tienda->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad (Positivo para agregar, negativo para restar)</label>
                        <input type="number" name="cantidad" id="cantidad" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción (Opcional)</label>
                        <textarea name="descripcion" id="descripcion" class="form-control"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar Ajuste</button>
                    <a href="{{ route('stock_movimientos.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
        </div>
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
