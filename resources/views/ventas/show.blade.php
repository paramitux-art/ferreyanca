@extends('template')

@section('title', 'Venta #'.$venta->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Venta No.{{ $venta->id }}</h1>

        <div class="card mb-4">
            <div class="card-header">Detalles de la Venta</div>
            <div class="card-body">
                <p><strong>Cliente:</strong> {{ $venta->cliente->persona->razon_social ?? 'Sin cliente' }}</p>
                <p><strong>Tienda:</strong> {{ $venta->tienda ? $venta->tienda->nombre : 'Sin tienda' }}</p>
                <p><strong>Tiendas involucradas:</strong>
@php
    $tiendasNombres = $venta->detalles->flatMap(function($detalle) {
        return $detalle->tiendas->map(function($dt) {
            return $dt->tienda ? $dt->tienda->nombre : null;
        })->filter();
    })->unique()->values();
@endphp
{{ $tiendasNombres->implode(', ') ?: 'Sin tiendas' }}
</p>

                <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha_hora)->format('d/m/Y H:i') }}</p>
                <p><strong>Número de Recibo:</strong> {{ $venta->numero_comprobante ?? 'N/A' }}</p>
                <p><strong>Tipo de Pago:</strong> {{ ucfirst($venta->tipo_pago) }}</p>
                <p><strong>Impuesto:</strong> ${{ number_format($venta->impuesto, 2) }}</p>
                <p><strong>Total:</strong> ${{ number_format($venta->total, 2) }}</p>
                <p><strong>Monto Pagado:</strong> ${{ number_format($venta->monto_pagado, 2) }}</p>
                <p><strong>Saldo Pendiente:</strong> ${{ number_format($venta->total - $venta->monto_pagado, 2) }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Productos</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Detalle Tiendas (Cantidad - Nombre Tienda)</th>
                            <th>Precio Venta</th>
                            <th>Impuesto</th>
                            <th>Descuento</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($venta->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td>
                                    <ul style="list-style: none; padding-left: 0;">
                                    @foreach ($detalle->tiendas as $detalleTienda)
                                        <li>
                                            {{ $detalleTienda->cantidad }} - {{ $detalleTienda->tienda->nombre ?? 'Sin tienda' }}
                                        </li>
                                    @endforeach
                                    </ul>
                                </td>
                                <td>${{ number_format($detalle->precio_venta, 2) }}</td>
                                <td>${{ number_format($detalle->impuesto, 2) }}</td>
                                <td>${{ number_format($detalle->descuento, 2) }}</td>
                                <td>${{ number_format(($detalle->cantidad * $detalle->precio_venta) + $detalle->impuesto - $detalle->descuento, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Volver</a>
            <a href="{{ route('ventas.pdf', $venta->id) }}" class="btn btn-success ml-2" id="generate-pdf">
                <i class="fas fa-file-pdf"></i> Guardar y Ver PDF
            </a>
            @if ($venta->total - $venta->monto_pagado > 0)
                <a href="{{ route('abonoscpc.create', $venta->id) }}" class="btn btn-success btn-sm rounded ml-2">
                    <i class="fas fa-plus"></i> Abonar
                </a>
            @endif
        </div>
    </div>
@endsection

@push('js')
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script> 

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script> 

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
@endpush
