@extends('template')

@section('title', 'Crear Cuenta Bancaria')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Nueva Cuenta Bancaria</h1>

    <form action="{{ route('cuentas_bancarias.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre_banco" class="form-label">Banco</label>
            <input type="text" name="nombre_banco" id="nombre_banco" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="numero_cuenta" class="form-label">Número de Cuenta</label>
            <input type="text" name="numero_cuenta" id="numero_cuenta" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tipo_cuenta" class="form-label">Tipo de Cuenta</label>
            <select name="tipo_cuenta" id="tipo_cuenta" class="form-control" required>
                <option value="Corriente">Corriente</option>
                <option value="Ahorro">Ahorro</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="saldo_actual" class="form-label">Saldo Inicial</label>
            <input type="number" step="0.01" name="saldo_actual" id="saldo_actual" class="form-control" required>
        </div>

        <button class="btn btn-primary" type="submit">Guardar</button>
        <a href="{{ route('cuentas_bancarias.index') }}" class="btn btn-secondary">Cancelar</a>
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