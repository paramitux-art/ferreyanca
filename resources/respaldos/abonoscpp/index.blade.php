@extends('template')

@section('title', 'Abono Cuentas Por Pagar')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Abono Cuentas Por Pagar</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Abono Cuentas Por Pagar</li>
        </ol>

        <div class="container mt-4">
            <h1>Cuentas por Pagar</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Proveedor</th>
                        <th>Fecha de Compra</th>
                        <th>Número de Comprobante</th>
                        <th>Total Original</th>
                        <th>Monto Pagado</th>
                        <th>Saldo Pendiente</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cuentas as $cuenta)
                        @php
                            $montoEgreso = $cuenta->compra && $cuenta->compra->egreso ? $cuenta->compra->egreso->monto : 0;
                            $montoAbonos = $cuenta->abonos->sum('monto');
                            $montoPagado = $montoEgreso + $montoAbonos;
                        @endphp
                        <tr>
                            <td>{{ $cuenta->id }}</td>
                            <td>
                                @if($cuenta->compra && $cuenta->compra->proveedor)
                                    {{ $cuenta->compra->proveedor->persona ? $cuenta->compra->proveedor->persona->razon_social : 'Sin razón social' }}
                                @elseif($cuenta->proveedor)
                                    {{ $cuenta->proveedor->persona ? $cuenta->proveedor->persona->razon_social : 'Sin razón social' }}
                                @else
                                    No asignado
                                @endif
                            </td>
                            <td>{{ $cuenta->compra ? $cuenta->compra->fecha_hora->format('d-m-Y') : 'Sin fecha' }}</td>
                            <td>{{ $cuenta->compra ? $cuenta->compra->numero_comprobante : 'Sin comprobante' }}</td>
                            <td>{{ $cuenta->compra ? number_format($cuenta->compra->total, 2) : 'No disponible' }}</td>
                            <td>{{ $montoPagado > 0 ? number_format($montoPagado, 2) : '0.00' }}</td>
                            <td>{{ number_format($cuenta->saldo_pendiente, 2) }}</td>
                            <td>
                                @if ($cuenta->compra)
                                    <a href="{{ route('abonoscpp.create', $cuenta->compra->id) }}" class="btn btn-primary">Registrar Abono</a>
                                @else
                                    <span class="text-muted">Sin compra asociada</span>
                                @endif
                                <a href="{{ route('abonoscpp.show', $cuenta->id) }}" class="btn btn-info">Ver Detalles</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">No hay cuentas por pagar registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @php
                $totalAbonosGlobal = $cuentas->sum(function ($cuenta) {
                    $montoEgreso = $cuenta->compra && $cuenta->compra->egreso ? $cuenta->compra->egreso->monto : 0;
                    $montoAbonos = $cuenta->abonos->sum('monto');
                    return $montoEgreso + $montoAbonos;
                });
            @endphp
            <p><strong>Total de Abonos Realizados (Global):</strong> {{ number_format($totalAbonosGlobal, 2) }}</p>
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