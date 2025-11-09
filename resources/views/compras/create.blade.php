@extends('template')

@section('title', 'Crear Compras')

@push('css')
<link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Crear Compra</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compra</a></li>
        <li class="breadcrumb-item active">Crear</li>
    </ol>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario de Compras</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('compras.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="proveedor_id" class="form-label">Proveedor:</label>
                        <select class="form-select" name="proveedor_id" id="proveedor_id" required>
                            <option value="" disabled {{ old('proveedor_id') ? '' : 'selected' }}>Seleccione un proveedor</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                    {{ $proveedor->persona->razon_social }}
                                </option>
                            @endforeach
                        </select>
                        @error('proveedor_id')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="fecha_hora" class="form-label">Fecha y Hora:</label>
                        <input type="date" name="fecha_hora" id="fecha_hora" class="form-control" value="{{ old('fecha_hora') }}" required>
                        @error('fecha_hora')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="numero_comprobante" class="form-label">Número de Comprobante:</label>
                        <input type="text" name="numero_comprobante" id="numero_comprobante" class="form-control" value="{{ old('numero_comprobante') }}" required>
                        @error('numero_comprobante')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tipo_pago" class="form-label">Tipo de Pago:</label>
                        <select name="tipo_pago" id="tipo_pago" class="form-select" onchange="toggleCamposPago()" required>
                            <option value="" disabled {{ old('tipo_pago') ? '' : 'selected' }}>Seleccione un tipo de pago</option>
                            <option value="deposito_efectivo" {{ old('tipo_pago') == 'deposito_efectivo' ? 'selected' : '' }}>Depósito Efectivo</option>
                            <option value="yapy" {{ old('tipo_pago') == 'yapy' ? 'selected' : '' }}>Yapy</option>
                            <option value="ach" {{ old('tipo_pago') == 'ach' ? 'selected' : '' }}>ACH</option>
                            <option value="credito" {{ old('tipo_pago') == 'credito' ? 'selected' : '' }}>Crédito</option>
                        </select>
                        @error('tipo_pago')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Cuenta Bancaria -->
                <div class="mb-3" id="cuenta_bancaria_container" style="display: {{ in_array(old('tipo_pago'), ['deposito_efectivo','yapy','ach']) ? 'block' : 'none' }};">
                    <label for="cuenta_bancaria_id" class="form-label">Cuenta Bancaria:</label>
                    <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="form-select">
                        <option value="" disabled {{ old('cuenta_bancaria_id') ? '' : 'selected' }}>Seleccione una cuenta</option>
                        @foreach ($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id') == $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->banco }} - {{ $cuenta->numero_cuenta }}
                            </option>
                        @endforeach
                    </select>
                    @error('cuenta_bancaria_id')
                        <small class="text-danger">{{ '*' . $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tienda_id" class="form-label">Tienda:</label>
                    <select name="tienda_id" id="tienda_id" class="form-select" required>
                        <option value="" disabled {{ old('tienda_id') ? '' : 'selected' }}>Seleccione una tienda</option>
                        @foreach ($tiendas as $tienda)
                            <option value="{{ $tienda->id }}" {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                                {{ $tienda->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('tienda_id')
                        <small class="text-danger">{{ '*' . $message }}</small>
                    @enderror
                </div>

                <!-- Productos -->
                <div class="mb-3">
                    <h2>Productos:</h2>
                    <table id="productos-table" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(old('productos'))
                                @foreach(old('productos') as $i => $p)
                                    <tr>
                                        <td>
                                            <select name="productos[{{ $i }}][producto_id]" class="form-select" onchange="calcularTotal()" required>
                                                <option value="" disabled {{ $p['producto_id'] ?? '' ? '' : 'selected' }}>Seleccione un producto</option>
                                                @foreach ($productos as $producto)
                                                    <option value="{{ $producto->id }}" {{ ($p['producto_id'] ?? '') == $producto->id ? 'selected' : '' }}>
                                                        {{ $producto->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="productos[{{ $i }}][cantidad]" value="{{ $p['cantidad'] ?? 1 }}" min="1" class="form-control" oninput="calcularTotal()" required>
                                        </td>
                                        <td>
                                            <input type="number" name="productos[{{ $i }}][precio]" value="{{ $p['precio'] ?? 0 }}" step="0.01" min="0" class="form-control" oninput="calcularTotal()" required>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger" onclick="eliminarProducto(this)">Eliminar</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td>
                                        <select name="productos[0][producto_id]" class="form-select" onchange="calcularTotal()" required>
                                            <option value="" selected disabled>Seleccione un producto</option>
                                            @foreach ($productos as $producto)
                                                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="productos[0][cantidad]" value="1" min="1" class="form-control" oninput="calcularTotal()" required>
                                    </td>
                                    <td>
                                        <input type="number" name="productos[0][precio]" step="0.01" min="0" class="form-control" oninput="calcularTotal()" required>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-success" onclick="agregarProducto()">Agregar</button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="impuesto" class="form-label">Impuesto:</label>
                        <input type="number" name="impuesto" id="impuesto" step="0.01" class="form-control" readonly value="{{ old('impuesto',0) }}">
                        @error('impuesto')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="total" class="form-label">Total:</label>
                        <input type="number" name="total" id="total" step="0.01" class="form-control" readonly value="{{ old('total',0) }}">
                        @error('total')
                            <small class="text-danger">{{ '*' . $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- Monto Pagado -->
                <div class="mb-3" id="monto_pagado_container" style="display: {{ old('tipo_pago') ? 'block' : 'none' }};">
                    <label for="monto_pagado" class="form-label">Monto Pagado:</label>
                    <input type="number" name="monto_pagado" id="monto_pagado" step="0.01" min="0" class="form-control" oninput="calcularPendiente()" value="{{ old('monto_pagado',0) }}">
                    @error('monto_pagado')
                        <small class="text-danger">{{ '*' . $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Guardar Compra</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    let contadorProductos = {{ old('productos') ? count(old('productos')) : 1 }};

    function agregarProducto() {
        let tabla = document.getElementById('productos-table').getElementsByTagName('tbody')[0];
        let nuevaFila = tabla.insertRow(tabla.rows.length);

        let celdaProducto = nuevaFila.insertCell(0);
        let celdaCantidad = nuevaFila.insertCell(1);
        let celdaPrecio = nuevaFila.insertCell(2);
        let celdaAcciones = nuevaFila.insertCell(3);

        celdaProducto.innerHTML = `
            <select name="productos[${contadorProductos}][producto_id]" class="form-select" onchange="calcularTotal()" required>
                <option value="" selected disabled>Seleccione un producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                @endforeach
            </select>
        `;
        celdaCantidad.innerHTML = `<input type="number" name="productos[${contadorProductos}][cantidad]" value="1" min="1" class="form-control" oninput="calcularTotal()" required>`;
        celdaPrecio.innerHTML = `<input type="number" name="productos[${contadorProductos}][precio]" step="0.01" min="0" class="form-control" oninput="calcularTotal()" required>`;
        celdaAcciones.innerHTML = `<button type="button" class="btn btn-danger" onclick="eliminarProducto(this)">Eliminar</button>`;

        contadorProductos++;
        calcularTotal();
    }

    function eliminarProducto(boton) {
        let fila = boton.parentNode.parentNode;
        fila.parentNode.removeChild(fila);
        calcularTotal();
    }

    function calcularTotal() {
        let tabla = document.getElementById('productos-table').getElementsByTagName('tbody')[0];
        let total = 0;

        for (let i = 0; i < tabla.rows.length; i++) {
            let cantidad = parseFloat(tabla.rows[i].cells[1].getElementsByTagName('input')[0].value) || 0;
            let precio = parseFloat(tabla.rows[i].cells[2].getElementsByTagName('input')[0].value) || 0;
            total += cantidad * precio;
        }

        let impuesto = total * 0;
        document.getElementById('impuesto').value = impuesto.toFixed(2);
        document.getElementById('total').value = (total + impuesto).toFixed(2);
    }

    function toggleCamposPago() {
        let tipoPago = document.getElementById('tipo_pago').value;
        let montoContainer = document.getElementById('monto_pagado_container');
        let cuentaContainer = document.getElementById('cuenta_bancaria_container');

        montoContainer.style.display = 
            (tipoPago === 'deposito_efectivo' || tipoPago === 'yapy' || tipoPago === 'ach' || tipoPago === 'credito')
            ? 'block' : 'none';

        cuentaContainer.style.display = 
            (tipoPago === 'deposito_efectivo' || tipoPago === 'yapy' || tipoPago === 'ach')
            ? 'block' : 'none';
    }
</script>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
@endpush
