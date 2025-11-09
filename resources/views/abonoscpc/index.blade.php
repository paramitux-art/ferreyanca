@extends('template')

@section('title', 'Abonos Cuentas por Cobrar')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Abonos Cuentas por Cobrar</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Abonos Cuentas por Cobrar</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla Abonos Cuentas por Cobrar</h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cuenta por Cobrar</th>
                                <th>Fecha</th>
                                <th>Monto Abonado</th>
                                <th>Método de Pago</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($abonos as $abono)
                                <tr>
                                    <td>{{ $abono->id }}</td>
                                    <td>{{ $abono->cuentaPorCobrar?->id ?? 'Cuenta no encontrada' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($abono->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ number_format($abono->monto, 2) }}</td>
                                    <td>{{ ucfirst($abono->metodo_pago) }}</td>
                                    <td>
    @if ($abono->cuentaPorCobrar?->venta_id)
        <a href="{{ route('abonoscpc.create', $abono->cuentaPorCobrar->venta_id) }}" class="btn btn-primary btn-sm mx-1">
            <i class="fas fa-plus"></i> Registrar Abono
        </a>
    @else
        <span class="text-muted">Sin venta asociada</span>
    @endif
    <a href="{{ route('abonoscpc.show', $abono->id) }}" class="btn btn-info btn-sm mx-1">
        <i class="fas fa-eye"></i> Ver Detalles
    </a>
</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay abonos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                <div class="mt-3">
                    <a href="{{ route('cuentaspc.index') }}" class="btn btn-secondary">Volver a Cuentas por Cobrar</a>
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