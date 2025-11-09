@extends('template')

@section('title', 'Registrar Abono')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Registrar Abono para Compra #{{ $compra->id }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('abonoscpp.index') }}">Cuentas por Pagar</a></li>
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

            <form action="{{ route('abonoscpp.store') }}" method="POST">
                @csrf
                <input type="hidden" name="cuenta_por_pagar_id" value="{{ $cuenta->id }}">
                <input type="hidden" name="compra_id" value="{{ $compra->id }}">

                <div class="form-group mb-3">
                    <label for="monto">Monto (Saldo Pendiente: {{ number_format($cuenta->saldo_pendiente, 2) }})</label>
                    <input type="number" name="monto" id="monto" class="form-control" step="0.01" min="0.01" max="{{ $cuenta->saldo_pendiente }}" value="{{ old('monto') }}" required>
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
                        <option value="yapy" {{ old('metodo_pago') == 'yapy' ? 'selected' : '' }}>Yapy</option>
                        <option value="ach" {{ old('metodo_pago') == 'ach' ? 'selected' : '' }}>ACH</option>
                    </select>
                    @error('metodo_pago')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Cuenta Bancaria -->
                <div class="form-group mb-3">
                    <label for="cuenta_bancaria_id">Cuenta Bancaria</label>
                    <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="form-control" required>
                        <option value="" disabled {{ old('cuenta_bancaria_id') ? '' : 'selected' }}>Seleccione una cuenta</option>
                        @foreach($cuentas as $c)
                            <option value="{{ $c->id }}" {{ old('cuenta_bancaria_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->banco }} - {{ $c->numero_cuenta }}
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
                <a href="{{ route('compras.edit', $compra->id) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
@endpush