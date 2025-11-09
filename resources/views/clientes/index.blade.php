@extends('template')

@section('title', 'Clientes')

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Clientes</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Clientes</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('clientes.create') }}" class="btn btn-warning rounded">Añadir nuevo registro</a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla de Clientes</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Documento</th>
                                <th>Tipo de persona</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->persona->razon_social }}</td>
                                    <td>{{ $cliente->persona->direccion }}</td>
                                    <td>
                                        <p class="fw-semibold mb-1">{{ $cliente->persona->documento->tipo_documento }}</p>
                                        <p class="text-muted mb-0">{{ $cliente->persona->numero_documento }}</p>
                                    </td>
                                    <td>{{ $cliente->persona->tipo_persona }}</td>
                                    <td>
                                        @if ($cliente->persona->estado == 1)
                                            <span class="badge rounded-pill cliente-estado text-white" data-estado="1">activo</span>
                                        @else
                                            <span class="badge rounded-pill cliente-estado text-white" data-estado="0">eliminado</span>
                                        @endif
                                    </td>

                                    <td class="d-flex">
                                        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-primary btn-sm mx-1 rounded btn-fixed-width">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('clientes.destroy', $cliente->persona->id) }}" method="POST" id="deleteForm{{ $cliente->persona->id }}">
                                            @csrf
                                            @method('DELETE')
                                            @if ($cliente->persona->estado == 1)
                                                <button type="submit" class="btn btn-danger btn-sm rounded btn-fixed-width">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-success btn-sm rounded btn-fixed-width">
                                                    <i class="fas fa-trash"></i> Restaurar
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.4.24/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // SweetAlert2 para la eliminación de clientes
            const deleteButtons = document.querySelectorAll('[id^="deleteForm"]');
            deleteButtons.forEach(button => {
                button.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = button;
                    const isRestore = form.querySelector('button').classList.contains('btn-success');
                    Swal.fire({
                        title: isRestore ? '¿Restaurar cliente?' : '¿Eliminar cliente?',
                        text: isRestore ? '¿Estás seguro de restaurar este cliente?' : '¿Estás seguro de eliminar este cliente?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: isRestore ? 'Restaurar' : 'Eliminar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Actualización de los badges de estado
            const badges = document.querySelectorAll('.cliente-estado');
            badges.forEach(badge => {
                const estado = badge.dataset.estado;
                if (estado == 1) {
                    badge.classList.remove('bg-danger');
                    badge.classList.add('bg-success');
                    badge.textContent = 'activo';
                } else {
                    badge.classList.remove('bg-success');
                    badge.classList.add('bg-danger');
                    badge.textContent = 'eliminado';
                }
            });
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