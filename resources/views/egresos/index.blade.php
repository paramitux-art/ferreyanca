@extends('template')

@section('title', 'Egresos')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Egresos</h1>
        <div class="text-center mb-4">
            <h3>Total de  Egresos: {{ number_format($totalEgresos, 2) }}</h3>
           
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Egresos</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('egresos.create') }}">
                <button type="button" class="btn btn-warning">Añadir nuevo registro</button>
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla Egresos</h6>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($egresos->isEmpty())
                    <p>No hay egresos registrados.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Concepto</th>
                                    <th>Monto Pagado</th>
                                    <th>Compra</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($egresos as $egreso)
                                    <tr>
                                        <td>{{ $egreso->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($egreso->fecha)->format('d-m-Y') }}</td>
                                        <td>{{ ucfirst($egreso->tipo) }}</td>
                                        <td>{{ $egreso->concepto }}</td>
                                        <td class="text-center">{{ number_format($egreso->monto, 2) }}</td>
                                        <td>
                                            @if ($egreso->compra)
                                                <a href="{{ route('compras.show', $egreso->compra->id) }}">
                                                    Compra #{{ $egreso->compra->id }}
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('egresos.show', $egreso->id) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('egresos.edit', $egreso->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('panel') }}" class="btn btn-secondary">Volver</a>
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