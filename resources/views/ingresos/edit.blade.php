@extends('template')

@section('title', 'Editar Ingresos')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1>Editar Ingreso #{{ $ingreso->id }}</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('ingresos.update', $ingreso->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="fecha">Fecha</label>
                        <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', $ingreso->fecha) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo" class="form-control" required>
                            <option value="venta" {{ $ingreso->tipo == 'venta' ? 'selected' : '' }}>Venta</option>
                            <option value="abono" {{ $ingreso->tipo == 'abono' ? 'selected' : '' }}>Abono</option>
                            <option value="servicio" {{ $ingreso->tipo == 'servicio' ? 'selected' : '' }}>Servicio</option>
                            <option value="otros" {{ $ingreso->tipo == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="concepto">Concepto</label>
                        <input type="text" name="concepto" id="concepto" class="form-control" value="{{ old('concepto', $ingreso->concepto) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="monto">Monto</label>
                        <input type="number" name="monto" id="monto" class="form-control" step="0.01" value="{{ old('monto', $ingreso->monto) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="venta_id">Venta (Opcional)</label>
                        <select name="venta_id" id="venta_id" class="form-control">
                            <option value="">Sin venta asociada</option>
                            @foreach ($ventas as $venta)
                                <option value="{{ $venta->id }}" {{ old('venta_id', $ingreso->venta_id) == $venta->id ? 'selected' : '' }}>
                                    Venta #{{ $venta->id }} - {{ $venta->cliente->persona->razon_social ?? 'Sin cliente' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Actualizar Ingreso</button>
            <a href="{{ route('ingresos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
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