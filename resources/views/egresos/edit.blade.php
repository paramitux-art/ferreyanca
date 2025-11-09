@extends('template')

@section('title', 'categorias')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4 text-center">Categorías</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Categorías</li>
    </ol>

    <form action="{{ route('egresos.update', $egreso) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="fecha">Fecha</label>
                        <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', $egreso->fecha) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="tipo">Tipo</label>
                        <select name="tipo" id="tipo" class="form-control" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="compra" {{ old('tipo', $egreso->tipo) == 'compra' ? 'selected' : '' }}>Compra</option>
                            <option value="nomina" {{ old('tipo', $egreso->tipo) == 'nomina' ? 'selected' : '' }}>Nómina</option>
                            <option value="servicios" {{ old('tipo', $egreso->tipo) == 'servicios' ? 'selected' : '' }}>Servicios</option>
                            <option value="mantenimiento" {{ old('tipo', $egreso->tipo) == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                            <option value="otros" {{ old('tipo', $egreso->tipo) == 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="concepto">Concepto</label>
                        <input type="text" name="concepto" id="concepto" class="form-control" value="{{ old('concepto', $egreso->concepto) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="monto">Monto</label>
                        <input type="number" name="monto" id="monto" class="form-control" step="0.01" value="{{ old('monto', $egreso->monto) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="tienda_id">Tienda</label>
                        <select name="tienda_id" id="tienda_id" class="form-control" required>
                            <option value="">Seleccione una tienda</option>
                            @foreach ($tiendas as $tienda)
                                <option value="{{ $tienda->id }}" {{ old('tienda_id', $egreso->tienda_id) == $tienda->id ? 'selected' : '' }}>
                                    {{ $tienda->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="compra_id">Compra (Opcional)</label>
                        <select name="compra_id" id="compra_id" class="form-control">
                            <option value="">Sin compra asociada</option>
                            @foreach ($compras as $compra)
                                <option value="{{ $compra->id }}" {{ old('compra_id', $egreso->compra_id) == $compra->id ? 'selected' : '' }}>
                                    Compra #{{ $compra->id }} - {{ $compra->total }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Actualizar Egreso</button>
            <a href="{{ route('egresos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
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

