@extends('template')

@section('title', 'Editar Compra')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Editar Compra #{{ $compra->id }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('panel') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('compras.index') }}">Compras</a></li>
            <li class="breadcrumb-item active">Editar</li>
        </ol>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detalles de la Compra</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('compras.update', $compra) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Datos básicos -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="proveedor_id" class="form-label">Proveedor:</label>
                            <select class="form-select" name="proveedor_id" id="proveedor_id" required>
                                <option value="" disabled>Seleccione un proveedor</option>
                                @foreach ($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id }}" {{ $compra->proveedor_id == $proveedor->id ? 'selected' : '' }}>
                                        {{ $proveedor->persona->razon_social }}
                                    </option>
                                @endforeach
                            </select>
                            @error('proveedor_id')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fecha_hora" class="form-label">Fecha:</label>
                            <input type="date" name="fecha_hora" id="fecha_hora" class="form-control" value="{{ $compra->fecha_hora->toDateString() }}" required>
                            @error('fecha_hora')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="numero_comprobante" class="form-label">Número de Comprobante:</label>
                            <input type="text" name="numero_comprobante" id="numero_comprobante" class="form-control" value="{{ $compra->numero_comprobante }}" required>
                            @error('numero_comprobante')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tipo_pago" class="form-label">Tipo de Pago:</label>
                            <select name="tipo_pago" id="tipo_pago" class="form-select" required onchange="toggleMontoPagado()">
                                <option value="efectivo" {{ $compra->tipo_pago == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                                <option value="credito" {{ $compra->tipo_pago == 'credito' ? 'selected' : '' }}>Crédito</option>
                            </select>
                            @error('tipo_pago')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="monto_pagado" class="form-label">Monto Pagado:</label>
                            <input type="number" name="monto_pagado" id="monto_pagado" step="0.01" min="0" class="form-control" value="{{ $compra->egreso ? $compra->egreso->monto : 0 }}" oninput="calcularPendiente()">
                            @error('monto_pagado')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tienda_id" class="form-label">Tienda:</label>
                            <select name="tienda_id" id="tienda_id" class="form-select" required>
                                <option value="" disabled>Seleccione una tienda</option>
                                @foreach ($tiendas as $tienda)
                                    <option value="{{ $tienda->id }}" {{ $compra->tienda_id == $tienda->id ? 'selected' : '' }}>
                                        {{ $tienda->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tienda_id')
                                <small class="text-danger">{{ '*' . $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <!-- Resumen financiero -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Impuesto:</label>
                            <input type="number" name="impuesto" id="impuesto" step="0.01" class="form-control" value="{{ $compra->impuesto }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total:</label>
                            <input type="number" name="total" id="total" step="0.01" class="form-control" value="{{ $compra->total }}" readonly>
                        </div>
                        <div class="col-md-4">
    <label class="form-label">Saldo Pendiente:</label>
    <input type="number" id="saldo_pendiente" step="0.01" class="form-control" value="{{ $compra->cuentasPorPagar->sum('saldo_pendiente') ?: 0 }}" readonly>
</div>
<div class="col-md-12 mt-2">
    <a href="{{ route('abonoscpp.create', $compra->id) }}" class="btn btn-info">Registrar Abono</a>
    @if ($compra->cuentasPorPagar->isNotEmpty() && $compra->cuentasPorPagar->flatMap->abonos->count() > 0)
        <h4>Abonos Registrados:</h4>
        <ul>
            @foreach ($compra->cuentasPorPagar->flatMap->abonos as $abono)
                <li>{{ $abono->fecha }} - {{ $abono->monto }} ({{ $abono->metodo_pago }}) @if($abono->notas) - {{ $abono->notas }} @endif</li>
            @endforeach
        </ul>
    @endif
</div>
                    </div>

                    <!-- Productos comprados -->
                    <div class="mb-3">
                        <h2>Productos Comprados:</h2>
                        <table id="productos-table" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>Subtotal</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($compra->detalles as $index => $detalle)
                                    <tr>
                                        <td>
                                            <select name="productos[{{ $index }}][producto_id]" class="form-select" onchange="calcularTotal()" required>
                                                <option value="" disabled>Seleccione un producto</option>
                                                @foreach ($productos as $producto)
                                                    <option value="{{ $producto->id }}" {{ $detalle->producto_id == $producto->id ? 'selected' : '' }}>
                                                        {{ $producto->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="productos[{{ $index }}][cantidad]" value="{{ $detalle->cantidad }}" min="1" class="form-control" oninput="calcularTotal()" required>
                                        </td>
                                        <td>
                                            <input type="number" name="productos[{{ $index }}][precio]" step="0.01" min="0" class="form-control" value="{{ $detalle->precio }}" oninput="calcularTotal()" required>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" value="{{ $detalle->cantidad * $detalle->precio }}" readonly>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger" onclick="eliminarProducto(this)">Eliminar</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No hay productos registrados para esta compra.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-success mt-2" onclick="agregarProducto()">Agregar Producto</button>
                    </div>

                    <!-- Botón de guardar -->
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Actualizar Compra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        let contadorProductos = {{ $compra->detalles->count() }};

        function agregarProducto() {
            let tabla = document.getElementById('productos-table').getElementsByTagName('tbody')[0];
            let nuevaFila = tabla.insertRow(tabla.rows.length);

            // Si la fila dice "No hay productos", eliminarla primero
            if (tabla.rows.length === 1 && tabla.rows[0].cells[0].colSpan === 5) {
                tabla.deleteRow(0);
            }

            let celdaProducto = nuevaFila.insertCell(0);
            let celdaCantidad = nuevaFila.insertCell(1);
            let celdaPrecio = nuevaFila.insertCell(2);
            let celdaSubtotal = nuevaFila.insertCell(3);
            let celdaAcciones = nuevaFila.insertCell(4);

            celdaProducto.innerHTML = `
                <select name="productos[${contadorProductos}][producto_id]" class="form-select" onchange="calcularTotal()" required>
                    <option value="" selected disabled>Seleccione un producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                    @endforeach
                </select>
            `;
            celdaCantidad.innerHTML = `
                <input type="number" name="productos[${contadorProductos}][cantidad]" value="1" min="1" class="form-control" oninput="calcularTotal()" required>
            `;
            celdaPrecio.innerHTML = `
                <input type="number" name="productos[${contadorProductos}][precio]" step="0.01" min="0" class="form-control" oninput="calcularTotal()" required>
            `;
            celdaSubtotal.innerHTML = `
                <input type="number" class="form-control" value="0" readonly>
            `;
            celdaAcciones.innerHTML = `
                <button type="button" class="btn btn-danger" onclick="eliminarProducto(this)">Eliminar</button>
            `;

            contadorProductos++;
            calcularTotal();
        }

        function eliminarProducto(boton) {
            let fila = boton.parentNode.parentNode;
            let tbody = fila.parentNode;
            fila.parentNode.removeChild(fila);

            // Si no quedan filas, agregar una fila vacía
            if (tbody.rows.length === 0) {
                let nuevaFila = tbody.insertRow(0);
                nuevaFila.insertCell(0).colSpan = 5;
                nuevaFila.cells[0].className = 'text-center';
                nuevaFila.cells[0].innerHTML = 'No hay productos registrados para esta compra.';
            }

            calcularTotal();
        }

        function calcularTotal() {
            let tabla = document.getElementById('productos-table').getElementsByTagName('tbody')[0];
            let total = 0;

            for (let i = 0; i < tabla.rows.length; i++) {
                if (tabla.rows[i].cells[0].colSpan !== 5) { // Ignorar fila "No hay productos"
                    let cantidad = parseFloat(tabla.rows[i].cells[1].getElementsByTagName('input')[0].value) || 0;
                    let precio = parseFloat(tabla.rows[i].cells[2].getElementsByTagName('input')[0].value) || 0;
                    let subtotal = cantidad * precio;
                    total += subtotal;
                    tabla.rows[i].cells[3].getElementsByTagName('input')[0].value = subtotal.toFixed(2);
                }
            }

            let impuesto = total * 0.07;
            document.getElementById('impuesto').value = impuesto.toFixed(2);
            document.getElementById('total').value = (total + impuesto).toFixed(2);
            calcularPendiente();
        }

        function calcularPendiente() {
            let total = parseFloat(document.getElementById('total').value) || 0;
            let montoPagado = parseFloat(document.getElementById('monto_pagado').value) || 0;
            let saldoPendiente = total - montoPagado;
            document.getElementById('saldo_pendiente').value = saldoPendiente.toFixed(2);
        }

        function toggleMontoPagado() {
            let tipoPago = document.getElementById('tipo_pago').value;
            let montoPagadoInput = document.getElementById('monto_pagado');
            if (tipoPago === 'efectivo') {
                montoPagadoInput.max = document.getElementById('total').value;
            } else {
                montoPagadoInput.removeAttribute('max');
            }
            calcularPendiente();
        }

        calcularTotal();
    </script>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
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