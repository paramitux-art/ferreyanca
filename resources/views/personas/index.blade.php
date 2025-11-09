@extends('template')

@section('title', 'personas')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush


@section('content')



<div class="container-fluid px-4">

    <h1 class="mt-4 text-center">Personas</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel')}}">Inicio</a></li>
        <li class="breadcrumb-item active">Personas</li>
    </ol>

    <div class="mb-4">
        <a href="{{route('personas.create')}}">
            <button type="button" class="btn btn-warning">Añadir nuevo registro</button></a>
    </div>

    <div class="container-fluid">

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tabla Personas</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
            <tr>
                <th>Razón Social</th>
                <th>Dirección</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Documento</th>
                <th>Número</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($personas as $persona)
                <tr>
                    <td>{{ $persona->razon_social }}</td>
                    <td>{{ $persona->direccion }}</td>
                    <td>{{ $persona->tipo_persona }}</td>
                    <td>{{ $persona->estado }}</td>
                    <td>{{ $persona->documento_id }}</td>
                    <td>{{ $persona->numero_documento }}</td>
                    <td>
                        <a href="{{ route('personas.edit', $persona) }}">Editar</a>
                        <form action="{{ route('personas.destroy', $persona) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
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
