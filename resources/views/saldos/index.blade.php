@extends('template')

@section('title', 'saldo')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush


@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4 text-center">Finanzas</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Finanzas</li>
    </ol>


    <div class="container mt-4">
        <h1>Dashboard Financiero</h1>
        <div class="row">
        <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">Saldo Total</div>
                        <div class="card-body">
                            <h3>${{ number_format($saldoTotal ?? 0, 2) }}</h3>
                        </div>
                    </div>
                </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">Egresos Totales</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalEgresos, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">Saldo Total</div>
                    <div class="card-body">
                        <h3>${{ number_format($saldoTotal, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">Total por Cobrar</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalPorCobrar, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">Total por Pagar</div>
                    <div class="card-body">
                        <h3>${{ number_format($totalPorPagar, 2) }}</h3>
                    </div>
                </div>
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

