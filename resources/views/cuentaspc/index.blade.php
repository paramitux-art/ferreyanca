@extends('template')

@section('title', 'Cuentas por Cobrar')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Cuentas por Cobrar <span class="text-muted">(Total: {{ number_format($totalPendiente, 2) }})</span></h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Cuentas por Cobrar</li>
        </ol>

        <!-- Formulario de Filtros -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('cuentaspc.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="fecha_fin" class="form-label">Fecha Fin</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="cliente_id" class="form-label">Cliente</label>
                        <select name="cliente_id" id="cliente_id" class="form-control">
                            <option value="">Todos</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ request('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->persona->razon_social }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                        <a href="{{ route('cuentaspc.index') }}" class="btn btn-secondary">Limpiar</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de Cuentas por Cobrar -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Lista de Cuentas por Cobrar</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Venta</th>
                                <th>Fecha Venta</th>
                                <th>Total Venta</th>
                                <th>Saldo Pendiente</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cuentasPorCobrar as $cuenta)
                                <tr>
                                    <td>{{ $cuenta->cliente ? $cuenta->cliente->persona->razon_social : 'Sin cliente' }}</td>
                                    <td>{{ $cuenta->venta->numero_comprobante }}</td>
                                    <td>{{ \Carbon\Carbon::parse($cuenta->venta->fecha_hora)->toDateString() }}</td>
                                    <td>{{ number_format($cuenta->venta->total, 2) }}</td>
                                    <td>{{ number_format($cuenta->saldo_pendiente, 2) }}</td>
                                    <td>
                                        <a href="{{ route('ventas.show', $cuenta->venta->id) }}" class="btn btn-info btn-sm rounded">
                                            <i class="fas fa-eye"></i> Ver Venta
                                        </a>
                                        <a href="/abonoscpc/create/{{ $cuenta->venta->id }}" class="btn btn-success btn-sm rounded">
                                            <i class="fas fa-plus"></i> Abonar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No hay cuentas por cobrar que coincidan con los filtros.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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