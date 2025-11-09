@extends('template')

@section('title', 'Registrar Arqueo de Caja')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registrar Arqueo de Caja</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('arqueos.store') }}" method="POST" onsubmit="calcularSaldoFinal(); return true;">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="fecha">Fecha</label>
                        <input type="date" name="fecha" id="fecha" class="form-control" value="{{ old('fecha', now()->toDateString()) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="tienda_id">Tienda</label>
                        <select name="tienda_id" id="tienda_id" class="form-control" required>
                            <option value="">Seleccione una tienda</option>
                            <option value="todas" {{ old('tienda_id') == 'todas' ? 'selected' : '' }}>Todas las Tiendas</option>
                            @foreach ($tiendas as $tienda)
                                <option value="{{ $tienda->id }}" {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                                    {{ $tienda->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="monto_inicial">Monto Inicial</label>
                        <input type="number" name="monto_inicial" id="monto_inicial" class="form-control" step="0.01" value="{{ old('monto_inicial', 0) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="ingresos">Ingresos (Ventas del Día - Tienda)</label>
                        <input type="number" name="ingresos" id="ingresos" class="form-control" step="0.01" value="0" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="egresos">Egresos (Del Día - Tienda)</label>
                        <input type="number" name="egresos" id="egresos" class="form-control" step="0.01" value="0" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="saldo_final">Saldo Final (Tienda)</label>
                        <input type="number" name="saldo_final" id="saldo_final" class="form-control" step="0.01" value="0" readonly>
                    </div>
                </div>
            </div>

            <!-- Arqueo General -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="ingresos_totales">Ingresos Totales (Todas las Tiendas)</label>
                        <input type="number" id="ingresos_totales" class="form-control" step="0.01" value="0" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="egresos_totales">Egresos Totales (Todas las Tiendas)</label>
                        <input type="number" id="egresos_totales" class="form-control" step="0.01" value="0" readonly>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Guardar Arqueo</button>
            <a href="{{ route('arqueos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function calcularSaldoFinal() {
            const montoInicial = parseFloat(document.getElementById('monto_inicial').value) || 0;
            const ingresos = parseFloat(document.getElementById('ingresos').value) || 0;
            const egresos = parseFloat(document.getElementById('egresos').value) || 0;
            const saldoFinal = montoInicial + ingresos - egresos;
            document.getElementById('saldo_final').value = saldoFinal.toFixed(2);
        }

        function actualizarIngresosYEgresos() {
            const fecha = document.getElementById('fecha').value;
            const tiendaId = document.getElementById('tienda_id').value;

            if (fecha && tiendaId) {
                $.ajax({
                    url: '{{ route('arqueos.ingresos') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        fecha: fecha,
                        tienda_id: tiendaId
                    },
                    success: function(response) {
                        console.log('Datos recibidos:', response); // Depuración
                        const ingresos = parseFloat(response.ingresos) || 0;
                        const egresos = parseFloat(response.egresos) || 0;
                        const ingresosTotales = parseFloat(response.ingresos_totales) || 0;
                        const egresosTotales = parseFloat(response.egresos_totales) || 0;

                        document.getElementById('ingresos').value = ingresos.toFixed(2);
                        document.getElementById('egresos').value = egresos.toFixed(2);
                        document.getElementById('ingresos_totales').value = ingresosTotales.toFixed(2);
                        document.getElementById('egresos_totales').value = egresosTotales.toFixed(2);

                        calcularSaldoFinal();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error AJAX:', status, error);
                        alert('Error al calcular ingresos y egresos');
                    }
                });
            } else {
                console.log('Fecha o tienda no seleccionada');
                document.getElementById('ingresos').value = '0.00';
                document.getElementById('egresos').value = '0.00';
                document.getElementById('ingresos_totales').value = '0.00';
                document.getElementById('egresos_totales').value = '0.00';
                calcularSaldoFinal();
            }
        }

        // Escuchar cambios
        document.getElementById('fecha').addEventListener('change', actualizarIngresosYEgresos);
        document.getElementById('tienda_id').addEventListener('change', actualizarIngresosYEgresos);
        document.getElementById('monto_inicial').addEventListener('input', calcularSaldoFinal);

        // Ejecutar al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            actualizarIngresosYEgresos();
            calcularSaldoFinal();
        });
    </script>
@endpush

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