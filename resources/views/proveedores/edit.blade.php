@extends('template')

@section('title', 'Editar proveedor')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Editar Proveedor</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('proveedores.index') }}">Proveedores</a></li>
            <li class="breadcrumb-item active">Editar proveedor</li>
        </ol>

        <div class="container w-100 border border-3 border-warning rounded p-4 mt-3">

        
        <form action="{{ route('proveedores.update', $proveedor) }}" method="POST">
    @csrf
    @method('PATCH')


                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="tipo_persona" class="form-label">Tipo de proveedor: <span
                                class="fw-bold">{{ strtoupper($proveedor->persona->tipo_persona) }}</span> </label>
                    </div>

                    <div class="col-md-12 mb-2" id="box-razon-social">
                        @if ($proveedor->persona->tipo_persona == 'natural')
                            <label id="label-natural" for="razon_social" class="form-label">Nombres y apellidos</label>
                        @else
                            <label id="label-juridica" for="razon_social" class="form-label">Nombre de la empresa</label>
                        @endif
                        <input required type="text" name="razon_social" id="razon_social" class="form-control"
                            value="{{ old('razon_social', $proveedor->persona->razon_social) }}">
                        @error('razon_social')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="direccion" class="form-label">Dirección:</label>
                        <input required type="text" name="direccion" id="direccion" class="form-control"
                            value="{{ old('direccion', $proveedor->persona->direccion) }}">
                        @error('direccion')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="documento_id" class="form-label">Tipo de documento:</label>
                        <select class="form-select" name="documento_id" id="documento_id">
                            @foreach ($documentos as $item)
                                @if ($proveedor->persona->documento_id == $item->id)
                                    <option selected value="{{ $item->id }}"
                                        {{ old('documento_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->tipo_documento }}</option>
                                @else
                                    <option value="{{ $item->id }}"
                                        {{ old('documento_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->tipo_documento }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('documento_id')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="numero_documento" class="form-label">Numero de documento:</label>
                        <input required type="text" name="numero_documento" id="numero_documento"
                            class="form-control"
                            value="{{ old('numero_documento', $proveedor->persona->numero_documento) }}">
                        @error('numero_documento')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-warning">Guardar</button>
                    </div>
                </div>
            </form>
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