@extends('template')

@section('title', 'Stock')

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
    <h1 class="mt-4 text-center">Stock</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Stock</li>
    </ol>

    <div class="mb-4">
        <a href="{{ route('stock.create') }}">
            <button type="button" class="btn btn-warning">Añadir nuevo registro</button>
        </a>
        <a href="{{ route('stock_movimientos.index') }}">
            <button type="button" class="btn btn-info">Ver Historial de Movimientos</button>
        </a>
    </div>

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla Stock</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Stock Total</th>
                                <th>Stock por Tienda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productos as $producto)
                            <tr>
                                <td>
                                    @if ($producto->img_path != null)
                                        <div id="foto" onclick="mostrarImagen(this)">
                                            <img src="{{ asset('storage/' . $producto->img_path) }}" width="80px" height="90px" alt="{{ $producto->nombre }}" class="product-image">
                                        </div>
                                        <div id="imageModal" onclick="cerrarModal()">
                                            <span id="closeModal">&times;</span>
                                            <img id="modalImage">
                                        </div>
                                    @else
                                        Sin imagen
                                    @endif
                                </td>
                                <td>{{ $producto->codigo }}</td>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->stocks->sum('cantidad') }}</td>
                                <td>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Tienda</th>
                                                <th>Cantidad</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($producto->stocks as $stock)
                                            <tr>
                                                <td>
                                                    @if ($stock->tienda)
                                                        {{ $stock->tienda->nombre }}
                                                    @else
                                                        Stock General
                                                    @endif
                                                </td>
                                                <td>{{ $stock->cantidad }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
@endsection

@push('js')
<!-- jQuery primero para que $ esté definido -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script> 

<!-- Custom scripts -->
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script> 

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

$(document).ready(function() {
    $('#dataTable').DataTable();

    // Inicializar Chart.js solo si existe el canvas
    var ctx = document.getElementById('myAreaChart');
    if (ctx) {
        var myAreaChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ["Enero", "Febrero", "Marzo", "Abril", "Mayo"],
                datasets: [{
                    label: "Ventas",
                    data: [0, 1000, 500, 1500, 1000],
                    backgroundColor: "rgba(78, 115, 223, 0.05)",
                    borderColor: "rgba(78, 115, 223, 1)",
                    borderWidth: 2
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: { beginAtZero: true },
                    y: { beginAtZero: true }
                }
            }
        });
    }
});
</script>

<!-- Page level plugins -->
<script src="vendor/chart.js/Chart.min.js"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
@endpush
