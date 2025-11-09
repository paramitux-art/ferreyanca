@extends('template')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@section('content')
    <h1>Editar Cuenta por Cobrar</h1>

    <form action="{{ route('cuentaspc.update', $cuenta->id) }}" method="POST">

    @csrf
    @method('PUT')

        <div>
            <label for="cliente_id">Cliente</label>
            <select name="cliente_id" id="cliente_id">
            @if(isset($clientes) && count($clientes) > 0)
    @foreach ($clientes as $cliente)
        <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
    @endforeach
@else
    <option value="">No hay clientes disponibles</option>
@endif
            </select>
        </div>

        <div>
            <label for="fecha">Fecha</label>
            <input type="date" name="fecha" value="{{ $cuenta->fecha }}">
        </div>

        <div>
            <label for="saldo_pendiente">Saldo Pendiente</label>
            <input type="number" name="saldo_pendiente" value="{{ $cuenta->saldo_pendiente }}">
        </div>

        <div>
            <button type="submit">Actualizar</button>
        </div>
    </form>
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