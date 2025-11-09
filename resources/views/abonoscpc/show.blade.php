@extends('template')

@section('title', 'Detalles de Cuenta por Cobrar - Abono #'.$abono->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Detalles de Cuenta por Cobrar - Abono No.{{ $abono->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cuentaspc.index') }}">Cuentas por Cobrar</a></li>
            <li class="breadcrumb-item active">Detalles</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información de la Cuenta</h6>
            </div>
            <div class="card-body">
                <p><strong>Cliente:</strong> {{ $abono->cuentaPorCobrar->venta->cliente ? $abono->cuentaPorCobrar->venta->cliente->persona->razon_social : 'No asignado' }}</p>
                <p><strong>Venta ID:</strong> {{ $abono->cuentaPorCobrar->venta_id ?? 'Sin venta asociada' }}</p>
                <p><strong>Fecha de Venta:</strong> {{ $abono->cuentaPorCobrar->venta ? $abono->cuentaPorCobrar->venta->fecha_hora->format('d-m-Y') : 'Sin fecha' }}</p>
                <p><strong>Número de Comprobante:</strong> {{ $abono->cuentaPorCobrar->venta ? $abono->cuentaPorCobrar->venta->numero_comprobante : 'Sin comprobante' }}</p>
                <p><strong>Total Original:</strong> {{ $abono->cuentaPorCobrar->venta ? number_format($abono->cuentaPorCobrar->venta->total, 2) : 'No disponible' }}</p>
                <p><strong>Saldo Pendiente:</strong> {{ number_format($abono->cuentaPorCobrar->saldo_pendiente, 2) }}</p>

                <h3>Productos Vendidos</h3>
                @if($abono->cuentaPorCobrar->venta && !$abono->cuentaPorCobrar->venta->detalles->isEmpty())
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Subtotal</th>
                                <th>Impuesto</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($abono->cuentaPorCobrar->venta->detalles as $detalle)
                                @php
                                    $subtotal = $detalle->cantidad * $detalle->precio_venta;
                                    $total = $subtotal + $detalle->impuesto;
                                @endphp
                                <tr>
                                    <td>{{ $detalle->producto ? $detalle->producto->nombre : 'Producto no encontrado' }}</td>
                                    <td>{{ $detalle->cantidad }}</td>
                                    <td>{{ number_format($detalle->precio_venta, 2) }}</td>
                                    <td>{{ number_format($subtotal, 2) }}</td>
                                    <td>{{ number_format($detalle->impuesto, 2) }}</td>
                                    <td>{{ number_format($total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right"><strong>Totales:</strong></td>

                                <td>{{ number_format($abono->cuentaPorCobrar->venta->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <p>No hay productos registrados para esta venta.</p>
                @endif

                <h3>Abonos Realizados</h3>
                @php
                    $cuenta = $abono->cuentaPorCobrar;
                    $abonos = $cuenta->abonos;
                    $totalAbonos = $cuenta->venta->monto_pagado ?? 0;
                @endphp
                @if($abonos->isEmpty() && !$cuenta->venta->monto_pagado)
                    <p>No hay abonos ni pagos iniciales registrados para esta cuenta.</p>
                @else
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Monto</th>
                                <th>Fecha</th>
                                <th>Método de Pago</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($cuenta->venta->monto_pagado > $abonos->sum('monto'))
                                <tr>
                                    <td>N/A</td>
                                    <td>{{ number_format($cuenta->venta->monto_pagado - $abonos->sum('monto'), 2) }}</td>
                                    <td>{{ $cuenta->venta->fecha_hora->format('d-m-Y') }}</td>
                                    <td>Efectivo (Pago Inicial)</td>
                                </tr>
                            @endif
                            @foreach($abonos as $abonoItem)
                                <tr>
                                    <td>{{ $abonoItem->id }}</td>
                                    <td>{{ number_format($abonoItem->monto, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($abonoItem->fecha)->format('d-m-Y') }}</td>
                                    <td>{{ ucfirst($abonoItem->metodo_pago) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p><strong>Total Pagado:</strong> {{ number_format($totalAbonos, 2) }}</p>
                @endif

                <div class="mt-3">
                    <a href="{{ route('abonoscpc.index') }}" class="btn btn-secondary">Volver</a>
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