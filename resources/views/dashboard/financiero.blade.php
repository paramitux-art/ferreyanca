@extends('template')

@section('title', 'Dashboard Financiero')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard Financiero</h1>

    <div class="row mt-4">
        <!-- Total Saldo Bancos -->
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Saldo Total en Bancos</h5>
                    <p class="card-text fs-3">${{ number_format($totalSaldoBancos, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Ingresos Mes -->
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ingresos del Mes</h5>
                    <p class="card-text fs-3">${{ number_format($totalIngresosMes, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Egresos Mes -->
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Egresos del Mes</h5>
                    <p class="card-text fs-3">${{ number_format($totalEgresosMes, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Últimos Movimientos -->
    <div class="card mb-4">
        <div class="card-header">
            Últimos Movimientos
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Banco</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimosMovimientos as $mov)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($mov->fecha)->format('d/m/Y') }}</td>
                            <td>{{ $mov->cuenta->nombre_banco ?? '-' }}</td>
                            <td>{{ ucfirst($mov->tipo) }}</td>
                            <td>
                                @if($mov->tipo === 'egreso')
                                    -${{ number_format($mov->monto, 2) }}
                                @else
                                    ${{ number_format($mov->monto, 2) }}
                                @endif
                            </td>
                            <td>{{ $mov->descripcion }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay movimientos recientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Gráfica Saldo por Banco -->
<div class="card mt-4">
    <div class="card-header">
        <h5>Saldo por Banco</h5>
    </div>
    <div class="card-body" style="display: block;">
        <canvas id="saldoBancosChart" height="100" style="width:100%; height: 300px;"></canvas>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('saldoBancosChart').getContext('2d');

        const saldoBancosChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($bancosNombres),
                datasets: [{
                    label: 'Saldo Actual (USD)',
                    data: @json($bancosSaldos),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                }
            }
        });
    });
</script>
@endsection
