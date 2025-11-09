@extends('template')

@section('title', 'Editar Producto')

@push('css')
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Editar Producto</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('productos.index') }}">Productos</a></li>
        <li class="breadcrumb-item active">Editar</li>
    </ol>

    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario de Edición</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- codigo -->
                <div class="col-md-6 mb-2">
                    <label for="codigo" class="form-label">Codigo:</label>
                    <input type="text" name="codigo" id="codigo" class="form-control" value="{{old('codigo',$producto->codigo)}}">
                    @error('codigo')
                        <small class="text-danger">{{'*'.$message}}</small>
                    @enderror
                </div>

                <!-- nombre del producto -->
                <div class="col-md-6 mb-2">

                    <label for="nombre">Nombre:</label>
                    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}" class="form-control" required>
                </div>

                <!-- descripción del producto -->
                <div class="col-md-6 mb-2">
                    <label for="descripcion" class="mt-3">Descripción:</label>
                    <textarea name="descripcion" id="descripcion" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
                </div>

                <!-- descripción del producto -->
                <div class="col-md-6 mb-2">
                    <label for="categoria_id" class="mt-3">Categoría:</label>
                    <select name="categoria_id" id="categoria_id" class="form-control" required>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" 
                                {{ $categoria->id == old('categoria_id', $producto->categoria_id) ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- marca del producto -->
                <div class="col-md-6 mb-2">                
                    <label for="marca_id" class="mt-3">Marca:</label>
                    <select name="marca_id" id="marca_id" class="form-control" required>
                        @foreach ($marcas as $marca)
                            <option value="{{ $marca->id }}" 
                                {{ $marca->id == old('marca_id', $producto->marca_id) ? 'selected' : '' }}>
                                {{ $marca->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- marca del producto -->
               <div class="col-md-6 mb-2">
                    <label for="presentacion_id" class="mt-3">Presentación:</label>
                    <select name="presentacion_id" id="presentacion_id" class="form-control">
                        @foreach ($presentaciones as $presentacion)
                            <option value="{{ $presentacion->id }}" 
                                {{ $presentacion->id == old('presentacion_id', $producto->presentacion_id) ? 'selected' : '' }}>
                                {{ $presentacion->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- imagen del producto -->
                <div class="col-md-6 mb-2">

                <label for="img_path" class="mt-3">Imagen:</label>
                    <input type="file" name="img_path" id="img_path" class="form-control">

                    @if($producto->img_path)
                        <div class="mt-3">
                            <p>Imagen Actual:</p>
                            <img src="{{ asset('storage/' . $producto->img_path) }}" alt="Imagen actual" width="150">
                        </div>
                    @endif
                </div>
                <!-- boton -->
                <div class="col-md-6 mb-2">                
                    <button type="submit" class="btn btn-primary mt-4">Guardar Cambios</button>
                </div>    
                </form>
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
