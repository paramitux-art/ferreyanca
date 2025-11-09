@extends('template')

@section('title', 'Ver Compra')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Ver Compra No.{{ $compra->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
            <li class="breadcrumb-item active">Ver</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detalles de la Compra</h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" id="success-message">
                        {!! session('success') !!}
                    </div>
                @endif

                @php
                    if ($compra->cuentasPorPagar->isNotEmpty()) {
                        // Si hay cuentas por pagar, tomar los abonos del primer registro
                        $montoPagado = $compra->cuentasPorPagar->first()->abonos->sum('monto');
                    } else {
                        // Si no hay cuentas por pagar, tomar los egresos
                        $montoPagado = $compra->egresos->sum('monto');
                    }

                    $saldoPendienteTotal = $compra->total - $montoPagado;
                @endphp

                <h3>Datos Básicos</h3>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Proveedor:</strong> {{ $compra->proveedor ? $compra->proveedor->persona->razon_social : 'No asignado' }}</p>
                        <p><strong>Fecha:</strong> {{ $compra->fecha_hora instanceof \Carbon\Carbon ? $compra->fecha_hora->format('d-m-Y') : \Carbon\Carbon::parse($compra->fecha_hora)->format('d-m-Y') }}</p>
                        <p><strong>Número de Comprobante:</strong> {{ $compra->numero_comprobante }}</p>
                        <p><strong>Tipo de Pago:</strong> {{ $compra->tipo_pago }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tienda:</strong> {{ $compra->tienda ? $compra->tienda->nombre : 'No asignada' }}</p>
                        <p><strong>Impuesto:</strong> {{ number_format($compra->impuesto, 2) }}</p>
                        <p><strong>Total:</strong> {{ number_format($compra->total, 2) }}</p>
                        <p><strong>Monto Pagado:</strong> {{ $montoPagado > 0 ? number_format($montoPagado, 2) : 'No hay pagos registrados' }}</p>
                        <p><strong>Saldo Pendiente:</strong> {{ $saldoPendienteTotal > 0 ? number_format($saldoPendienteTotal, 2) : 'No hay saldo pendiente' }}</p>
                    </div>
                </div>

                <h3>Productos Comprados</h3>
                @if ($compra->detalles->isEmpty())
                    <p>No hay productos registrados para esta compra.</p>
                @else
                    @php
                        $totalSubtotales = $compra->detalles->sum(function($detalle) {
                            return $detalle->cantidad * $detalle->precio;
                        });
                        $impuesto = $compra->impuesto;
                        $totalCompra = $totalSubtotales + $impuesto;
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($compra->detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->producto ? $detalle->producto->nombre : 'Producto no encontrado' }}</td>
                                        <td>{{ $detalle->cantidad }}</td>
                                        <td>{{ number_format($detalle->precio, 2) }}</td>
                                        <td>{{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total Subtotal</strong></td>
                                    <td><strong>{{ number_format($totalSubtotales, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Impuesto</strong></td>
                                    <td><strong>{{ number_format($impuesto, 2) }}</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                                    <td><strong>{{ number_format($totalCompra, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Nueva sección: Pagos Realizados -->
                <h3>Pagos Realizados</h3>
                @if ($compra->cuentasPorPagar->isNotEmpty() || $compra->egresos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fecha</th>
                                    <th>Método de Pago</th>
                                    <th>Notas</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($compra->cuentasPorPagar->isNotEmpty())
                                    <!-- Solo abonos cuando hay cuenta por pagar -->
                                    @foreach ($compra->cuentasPorPagar->first()->abonos as $abono)
                                        <tr>
                                            <td>{{ $abono->id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($abono->fecha)->format('d-m-Y') }}</td>
                                            <td>{{ $abono->metodo_pago }}</td>
                                            <td>{{ $abono->notas ?? 'Sin notas' }}</td>
                                            <td class="text-right">{{ number_format($abono->monto, 2) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <!-- Solo egresos cuando NO hay cuenta por pagar -->
                                    @foreach ($compra->egresos as $egreso)
                                        <tr>
                                            <td>{{ $egreso->id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($egreso->fecha)->format('d-m-Y') }}</td>
                                            <td>{{ $egreso->metodo_pago ?? 'Efectivo' }}</td>
                                            <td>{{ $egreso->descripcion ?? 'Pago de la compra' }}</td>
                                            <td class="text-right">{{ number_format($egreso->monto, 2) }}</td>
                                        </tr>
                                    @endforeach
                                @endif

                                <!-- Total Pagado -->
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Total Pagado</strong></td>
                                    <td class="text-right"><strong>{{ number_format($montoPagado, 2) }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No hay abonos ni pagos iniciales registrados para esta compra.</p>
                @endif

                <div class="mt-3">
                    <a href="{{ route('compras.index') }}" class="btn btn-secondary">Volver</a>
                    <a href="{{ route('compras.pdf', $compra) }}" class="btn btn-success ml-2" id="generate-pdf" target="_blank">
                        <i class="fas fa-file-pdf"></i> Guardar y Ver PDF
                    </a>
                    @if ($saldoPendienteTotal > 0)
                        <a href="{{ route('abonoscpp.create', $compra->id) }}" class="btn btn-success btn-sm rounded ml-2">
                            <i class="fas fa-plus"></i> Abonar
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                const link = successMessage.querySelector('a');
                if (link) {
                    window.open(link.href, '_blank');
                }
            }
        });
    </script>
@endpush

@push('js')
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script> 
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script> 
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
    <script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
@endpush
