@extends('template')

@section('title', 'Registrar Abono - Venta #'.$venta->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registrar Abono para Venta No.{{ $venta->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cuentaspc.index') }}">Cuentas por Cobrar</a></li>
            <li class="breadcrumb-item active">Registrar Abono</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Nuevo Abono</h6>
            </div>
            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p><strong>Cliente:</strong> {{ $venta->cliente ? $venta->cliente->persona->razon_social : 'Sin cliente' }}</p>
                <p><strong>Total Venta:</strong> ${{ number_format($venta->total, 2) }}</p>
                <p><strong>Monto Pagado:</strong> ${{ number_format($venta->monto_pagado, 2) }}</p>
                <p><strong>Saldo Pendiente:</strong> ${{ number_format($saldoPendiente, 2) }}</p>

                <form action="{{ route('abonoscpc.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cuenta_por_cobrar_id" value="{{ $cuentaPorCobrar->id }}">
                    <input type="hidden" name="venta_id" value="{{ $venta->id }}">

                    <div class="form-group mb-3">
                        <label for="monto">Monto (Saldo Pendiente: {{ number_format($saldoPendiente, 2) }})</label>
                        <input type="number" name="monto" id="monto" class="form-control" step="0.01" min="0.01" max="{{ $saldoPendiente }}" value="{{ old('monto') }}" required>
                        @error('monto')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="fecha">Fecha</label>
                        <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', now()->toDateString()) }}" required>
                        @error('fecha')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="metodo_pago">Método de Pago</label>
                        <select name="metodo_pago" id="metodo_pago" class="form-control" required>
                            <option value="efectivo" {{ old('metodo_pago') == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="tarjeta" {{ old('metodo_pago') == 'tarjeta' ? 'selected' : '' }}>Tarjeta</option>
                            <option value="transferencia" {{ old('metodo_pago') == 'transferencia' ? 'selected' : '' }}>Transferencia</option>
                        </select>
                        @error('metodo_pago')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- AQUÍ ESTÁ EL CAMPO QUE FALTABA -->
                    <div class="form-group mb-3">
                        <label for="cuenta_bancaria_id">Cuenta Bancaria</label>
                        <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="form-control" required>
                            <option value="">-- Seleccione una cuenta --</option>
                            @foreach($cuentas as $cuenta)
                                <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id') == $cuenta->id ? 'selected' : '' }}>
                                    {{ $cuenta->nombre_banco }} ({{ $cuenta->numero_cuenta ?? 'Sin número' }})
                                </option>
                            @endforeach
                        </select>
                        @error('cuenta_bancaria_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="notas">Notas</label>
                        <textarea name="notas" id="notas" class="form-control">{{ old('notas') }}</textarea>
                        @error('notas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar Abono</button>
                    <a href="{{ route('ventas.show', $venta->id) }}" class="btn btn-secondary">Cancelar</a>
                </form>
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