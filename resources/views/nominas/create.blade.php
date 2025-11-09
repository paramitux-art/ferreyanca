@extends('template')

@section('title', 'Registrar Nómina')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Registrar Nómina</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('nominas.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="empleado_id">Empleado</label>
                        <select name="empleado_id" id="empleado_id" class="form-control" required>
                            <option value="">Seleccione un empleado</option>
                            @foreach ($empleados as $empleado)
                                <option value="{{ $empleado->id }}" {{ old('empleado_id') == $empleado->id ? 'selected' : '' }}>
                                    {{ $empleado->nombre }} ({{ $empleado->cedula ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="fecha_inicio">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="fecha_fin">Fecha Fin</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="tienda_id">Tienda</label>
                        <select name="tienda_id" id="tienda_id" class="form-control" required>
                            <option value="">Seleccione una tienda</option>
                            @foreach ($tiendas as $tienda)
                                <option value="{{ $tienda->id }}" {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                                    {{ $tienda->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Guardar Nómina</button>
            <a href="{{ route('nominas.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.getElementById('empleado_id').addEventListener('change', function() {
            const empleadoId = this.value;

            if (empleadoId) {
                $.ajax({
                    url: '{{ route('nominas.tienda-empleado') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        empleado_id: empleadoId
                    },
                    success: function(response) {
                        console.log('Tienda recibida:', response.tienda_id); // Depuración
                        const tiendaSelect = document.getElementById('tienda_id');
                        tiendaSelect.value = response.tienda_id || ''; // Si no hay tienda, deja vacío
                    },
                    error: function(xhr, status, error) {
                        console.error('Error AJAX:', status, error);
                        alert('Error al obtener la tienda del empleado');
                    }
                });
            } else {
                document.getElementById('tienda_id').value = '';
            }
        });

        // Precargar la tienda si hay un empleado seleccionado al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            const empleadoId = document.getElementById('empleado_id').value;
            if (empleadoId) {
                document.getElementById('empleado_id').dispatchEvent(new Event('change'));
            }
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