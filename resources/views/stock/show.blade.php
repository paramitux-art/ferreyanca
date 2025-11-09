@extends('template')

@section('title', 'Detalles del Producto')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Detalles del Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Detalles del Producto</li>
    </ol>

    <div class="mb-4">
        <a href="{{ route('stock.create') }}">
            <button type="button" class="btn btn-warning">Añadir nuevo registro</button>
        </a>
    </div>

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detalles del Producto</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <h2>{{ $producto->nombre }}</h2>
                    <p><strong>Código:</strong> {{ $producto->codigo }}</p>
                    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
                    <p><strong>Categoría:</strong> {{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
                    <p><strong>Marca:</strong> {{ $producto->marca->nombre ?? 'Sin marca' }}</p>
                    <p><strong>Presentación:</strong> {{ $producto->presentacion->nombre ?? 'Sin presentación' }}</p>

                    <h3>Stock en Tiendas</h3>
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tienda</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($producto->stocks as $stock)
                                <tr>
                                    <td>{{ $stock->tienda->nombre ?? 'Sin tienda asignada' }}</td>
                                    <td>{{ $stock->cantidad }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2">No hay stock registrado</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
@endpush