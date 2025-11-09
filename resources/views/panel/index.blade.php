@extends('template')

@section('title', 'Panel Principal')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Finanzas</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item active">Finanzas</li>
    </ol>

    @if(isset($error))
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @endif

    <div class="container mt-4">
        <h1>Dashboard Financiero</h1>
        <div class="row">
            <!-- Ingresos Totales -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">Ingresos Totales</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalIngresos ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Egresos Totales -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">Egresos Totales</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalEgresos ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Saldo Total -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">Saldo Total</div>
                    <div class="card-body">
                        <h3>${{ number_format($saldoTotal ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Total por Cobrar -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">Total por Cobrar</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalPorCobrar ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total por Pagar -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">Total por Pagar</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalPorPagar ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script> 
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script> 
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('js/demo/chart-pie-demo.js') }}"></script>
@endpush
