@extends('template')

@section('title', 'Stock Movimientos')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@push('css')
    <style>
        #foto {
            width: 50px;
            height: 50px;
            overflow: hidden;
            margin: 20px;
            display: inline-block;
            cursor: pointer;
        }

        #foto img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #foto:hover img {
            transform: scale(0.5) translateY(-80%);
            position: absolute;
            z-index: 10;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
        }

        #imageModal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        #imageModal img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.5);
            cursor: zoom-in;
        }

        #closeModal {
            position: absolute;
            top: 20px;
            right: 40px;
            font-size: 40px;
            color: white;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Stock Movimientos</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Stock Movimientos</li>
        </ol>

        <div class="mb-4">
        </div>

        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tabla Stock Movimientos</h6>
                </div>
                <div class="card-body">
                <form action="{{ route('stock_movimientos.index') }}" method="GET">
    <div class="row">
        <div class="col-md-3">
            <label for="fecha_inicio">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
        </div>
        <div class="col-md-3">
            <label for="fecha_fin">Fecha Fin</label>
            <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
        </div>
        <div class="col-md-2">
            <label for="tipo">Tipo</label>
            <select name="tipo" id="tipo" class="form-control">
                <option value="">Todos</option>
                <option value="entrada" {{ request('tipo') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                <option value="salida" {{ request('tipo') == 'salida' ? 'selected' : '' }}>Salida</option>
                <option value="ajuste" {{ request('tipo') == 'ajuste' ? 'selected' : '' }}>Ajuste</option>
            </select>
        </div>
        <div class="col-md-2">
            <label for="producto_id">Producto</label>
            <select name="producto_id" id="producto_id" class="form-control">
                <option value="">Todos</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}" {{ request('producto_id') == $producto->id ? 'selected' : '' }}>{{ $producto->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="tienda_id">Tienda</label>
            <select name="tienda_id" id="tienda_id" class="form-control">
                <option value="">Todas</option>
                @foreach ($tiendas as $tienda)
                    <option value="{{ $tienda->id }}" {{ request('tienda_id') == $tienda->id ? 'selected' : '' }}>{{ $tienda->nombre }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3">Filtrar</button>
    <a href="{{ route('stock.index') }}" class="btn btn-info mt-3">Regresar a Stock</a>
</form>


                    <div class="card shadow mb-4 mt-4">
                    <div class="card-header py-3 d-flex justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Historial de Movimientos</h6>
                        
                        @php
                            $filtros = [];
                            if (request('fecha_inicio') && request('fecha_fin')) {
                                $filtros[] = 'Desde ' . request('fecha_inicio') . ' hasta ' . request('fecha_fin');
                            }
                            if (request('tipo')) {
                                $filtros[] = 'Tipo: ' . ucfirst(request('tipo'));
                            }
                            if (request('producto_id')) {
                                $producto = \App\Models\Producto::find(request('producto_id'));
                                $filtros[] = 'Producto: ' . ($producto ? $producto->nombre : 'Desconocido');
                            }
                            if (request('tienda_id')) {
                                $tienda = \App\Models\Tienda::find(request('tienda_id'));
                                $filtros[] = 'Tienda: ' . ($tienda ? $tienda->nombre : 'Desconocida');
                            }
                        @endphp

                        @if(count($filtros) > 0)
                            <span class="text-warning font-weight-bold">
                                Filtro activo: {{ implode(' | ', $filtros) }}
                            </span>
                        @else
                            <span class="text-muted">Sin filtros aplicados</span>
                        @endif
                    </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Tienda</th>
                                            <th>Cantidad</th>
                                            <th>Tipo</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($movimientos as $movimiento)
                                            <tr>
                                                <td>{{ $movimiento->producto->nombre }}</td>
                                                <td>{{ $movimiento->tienda->nombre }}</td>
                                                <td class="text-center ">{{ abs($movimiento->cantidad) }}</td>
                                                <td class="text-center {{ $movimiento->tipo == 'salida' ? 'text-danger' : 'text-info' }}">
                                                    {{ $movimiento->tipo }}
                                                </td>
                                                <td class="text-center ">
                                                    @if ($movimiento->fecha_movimiento)
                                                        {{ \Carbon\Carbon::parse($movimiento->fecha_movimiento)->format('d/m/Y') }}
                                                    @else
                                                        --
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function mostrarImagen(elemento) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = elemento.querySelector('img').src;
            modal.style.display = 'flex';
        }

        function cerrarModal() {
            document.getElementById('imageModal').style.display = 'none';
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });
    </script>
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