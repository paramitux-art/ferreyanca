@extends('template')

@section('title', 'Tiendas')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Tiendas</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Tiendas</li>
        </ol>

        <div class="mb-4">
            <a href="{{ route('tiendas.create') }}" class="btn btn-warning rounded">Añadir nuevo registro</a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla de Tiendas</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tiendas as $tienda)
                                <tr>
                                    <td>{{ $tienda->nombre }}</td>
                                    <td>{{ $tienda->direccion }}</td>
                                    <td>
                                        @if ($tienda->estado == 1)
                                            <span class="badge rounded-pill tienda-estado text-white" data-estado="1">activo</span>
                                        @else
                                            <span class="badge rounded-pill tienda-estado text-white" data-estado="0">eliminado</span>
                                        @endif
                                    </td>
                                    <td class="d-flex">
                                        <a href="{{ route('tiendas.edit', $tienda) }}" class="btn btn-primary btn-sm mx-1 rounded btn-fixed-width">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('tiendas.estado', $tienda) }}" method="POST" id="estadoForm{{ $tienda->id }}">
                                            @csrf
                                            @method('POST')
                                            @if ($tienda->estado == 1)
                                                <button type="submit" class="btn btn-danger btn-sm rounded btn-fixed-width">
                                                    <i class="fas fa-trash"></i> Desactivar
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-success btn-sm rounded btn-fixed-width">
                                                    <i class="fas fa-trash"></i> Activar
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
            const estadoButtons = document.querySelectorAll('[id^="estadoForm"]');
            estadoButtons.forEach(button => {
                button.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = button;
                    const isActivate = form.querySelector('button').classList.contains('btn-success');
                    Swal.fire({
                        title: isActivate ? '¿Activar tienda?' : '¿Desactivar tienda?',
                        text: isActivate ? '¿Estás seguro de activar esta tienda?' : '¿Estás seguro de desactivar esta tienda?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: isActivate ? 'Activar' : 'Desactivar',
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

            const badges = document.querySelectorAll('.tienda-estado');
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