@extends('template')

@section('title', 'Nueva Venta')

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Nueva Venta</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ventas.store') }}" method="POST" onsubmit="updateTotal(); return validateForm();">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cliente_id">Cliente</label>
                        <select name="cliente_id" id="cliente_id" class="form-control">
                            <option value="" {{ old('cliente_id') === null ? 'selected' : '' }}>Seleccione un cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->persona->razon_social }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="datetime-local" name="fecha_hora" class="form-control" value="{{ old('fecha_hora', now()->toDateTimeLocalString()) }}" required>
                        @error('fecha_hora')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Comprobante</label>
                        <select name="comprobante_id" class="form-control">
                            <option value="" {{ old('comprobante_id') === null ? 'selected' : '' }}>Sin comprobante</option>
                            @foreach ($comprobantes as $comprobante)
                                <option value="{{ $comprobante->id }}" {{ old('comprobante_id') == $comprobante->id ? 'selected' : '' }}>
                                    {{ $comprobante->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('comprobante_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                     <!-- <div class="form-group">
                        <label for="tienda_id">Tienda</label>
                        <select name="tienda_id" id="tienda_id" class="form-control" required>
                            <option value="" disabled {{ old('tienda_id') ? '' : 'selected' }}>Seleccione una tienda</option>
                            @foreach ($tiendas as $tienda)
                                <option value="{{ $tienda->id }}" {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                                    {{ $tienda->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('tienda_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>  -->
                    <div class="form-group">
                        <label>Tipo de Pago</label>
                        <select name="tipo_pago" id="tipo_pago" class="form-control" required>
                            <option value="contado" {{ old('tipo_pago') == 'contado' ? 'selected' : '' }}>Contado</option>
                            <option value="credito" {{ old('tipo_pago') == 'credito' ? 'selected' : '' }}>Crédito</option>
                        </select>
                        @error('tipo_pago')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Método de Pago</label>
                        <select name="metodo_pago" id="metodo_pago" class="form-control" required>
                            <option value="efectivo" {{ old('metodo_pago') == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="ACH" {{ old('metodo_pago') == 'ACH' ? 'selected' : '' }}>ACH</option>
                            <option value="Yapy" {{ old('metodo_pago') == 'Yapy' ? 'selected' : '' }}>Yapy</option>
                        </select>
                        @error('metodo_pago')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="cuenta_bancaria_id">Cuenta Bancaria</label>
                        <select name="cuenta_bancaria_id" id="cuenta_bancaria_id" class="form-control" required>
                            <option value="" disabled {{ old('cuenta_bancaria_id') ? '' : 'selected' }}>Seleccione una cuenta</option>
                            @foreach ($cuentas as $cuenta)
                                <option value="{{ $cuenta->id }}" {{ old('cuenta_bancaria_id') == $cuenta->id ? 'selected' : '' }}>
                                    {{ $cuenta->banco }} - {{ $cuenta->numero_cuenta }}
                                </option>
                            @endforeach
                        </select>
                        @error('cuenta_bancaria_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <h3>Productos</h3>
            <div id="productos">
                <div class="row producto-row mt-2">
                    <div class="col-md-3">
                        <label>Producto</label>
                        <select name="productos[0][producto_id]" class="form-control producto-select" required>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}"
                                        data-stocks='{{ json_encode($stocks[$producto->id] ?? []) }}'>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Cantidades por Tienda</label>
                        <div class="cantidades-tienda">
                            @foreach ($tiendas as $tienda)
                                <div class="form-group">
                                    <label>{{ $tienda->nombre }} (Stock: <span class="stock-tienda" data-tienda-id="{{ $tienda->id }}">0</span>)</label>
                                    <input type="number"
                                           name="productos[0][cantidades][{{ $tienda->id }}]"
                                           class="form-control cantidad-tienda"
                                           min="0"
                                           value="0">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label>Precio Venta</label>
                        <input type="number"
                               name="productos[0][precio_venta]"
                               class="form-control precio-venta"
                               step="0.01"
                               required>
                    </div>
                    <div class="col-md-2">
                        <label>Descuento</label>
                        <input type="number"
                               name="productos[0][descuento]"
                               class="form-control descuento"
                               step="0.01"
                               value="0">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger mt-4" onclick="removeProducto(this)">X</button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-secondary mt-2" onclick="addProducto()">Añadir Producto</button>

            <input type="hidden" name="impuesto" id="impuesto-total" value="0">

            <div class="form-group mt-3">
                <label>Total</label>
                <input type="number" name="total" id="total" class="form-control" step="0.01" value="0" required readonly>
            </div>
            <div class="form-group">
                <label>Monto Pagado</label>
                <input type="number" name="monto_pagado" id="monto_pagado" class="form-control" step="0.01" value="0">
            </div>

            <button type="submit" class="btn btn-primary mt-3">Registrar Venta</button>
            <a href="{{ route('ventas.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        const TAX_RATE = {{ $taxRate }};
        let productoIndex = 1;

        function addProducto() {
            const div = document.createElement('div');
            div.className = 'row producto-row mt-2';
            div.innerHTML = `
                <div class="col-md-3">
                    <label>Producto</label>
                    <select name="productos[${productoIndex}][producto_id]" class="form-control producto-select" required>
                        @foreach ($productos as $producto)
                            <option value="{{ $producto->id }}"
                                    data-stocks='{{ json_encode($stocks[$producto->id] ?? []) }}'>
                                {{ $producto->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Cantidades por Tienda</label>
                    <div class="cantidades-tienda">
                        @foreach ($tiendas as $tienda)
                            <div class="form-group">
                                <label>{{ $tienda->nombre }} (Stock: <span class="stock-tienda" data-tienda-id="{{ $tienda->id }}">0</span>)</label>
                                <input type="number"
                                       name="productos[${productoIndex}][cantidades][{{ $tienda->id }}]"
                                       class="form-control cantidad-tienda"
                                       min="0"
                                       value="0">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-2">
                    <label>Precio Venta</label>
                    <input type="number"
                           name="productos[${productoIndex}][precio_venta]"
                           class="form-control precio-venta"
                           step="0.01"
                           required>
                </div>
                <div class="col-md-2">
                    <label>Descuento</label>
                    <input type="number"
                           name="productos[${productoIndex}][descuento]"
                           class="form-control descuento"
                           step="0.01"
                           value="0">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger mt-4" onclick="removeProducto(this)">X</button>
                </div>
            `;
            document.getElementById('productos').appendChild(div);
            productoIndex++;
            updatePrecios();
            updateStocks();
            updateTotal();
        }

        function removeProducto(button) {
            button.parentElement.parentElement.remove();
            updateTotal();
        }

        function updatePrecios() {
            document.querySelectorAll('.producto-row').forEach(row => {
                const select = row.querySelector('.producto-select');
                const precioVentaInput = row.querySelector('.precio-venta');
                let stocks = {};
                try {
                    const dataStocks = select.options[select.selectedIndex].getAttribute('data-stocks');
                    console.log(`Data-stocks crudo para producto ID ${select.value}:`, dataStocks);
                    stocks = JSON.parse(dataStocks);
                    console.log(`Stocks parseado para producto ID ${select.value}:`, stocks);
                } catch (e) {
                    console.error(`Error parseando data-stocks para producto ID ${select.value}:`, e);
                    precioVentaInput.value = '';
                    return;
                }

                let totalPrecio = 0;
                let count = 0;
                for (const tiendaId in stocks) {
                    const precio = parseFloat(stocks[tiendaId].precio_venta);
                    console.log(`Tienda ID ${tiendaId}, Precio encontrado: ${precio}`);
                    if (!isNaN(precio) && precio > 0) {
                        totalPrecio += precio;
                        count++;
                    }
                }

                const precioPromedio = count > 0 ? totalPrecio / count : 0;
                console.log(`Producto ID ${select.value}, Precio promedio: ${precioPromedio.toFixed(2)}`);
                precioVentaInput.value = precioPromedio > 0 ? precioPromedio.toFixed(2) : '';
            });
            updateTotal();
        }

        function updateStocks() {
            document.querySelectorAll('.producto-row').forEach(row => {
                const select = row.querySelector('.producto-select');
                let stocks = {};
                try {
                    stocks = JSON.parse(select.options[select.selectedIndex].getAttribute('data-stocks'));
                } catch (e) {
                    console.error('Error parseando data-stocks:', e);
                    return;
                }

                row.querySelectorAll('.stock-tienda').forEach(span => {
                    const tiendaId = span.getAttribute('data-tienda-id');
                    const cantidad = stocks[tiendaId] ? parseInt(stocks[tiendaId].cantidad) || 0 : 0;
                    span.textContent = cantidad;
                });
            });
        }

        function updateTotal() {
            let total = 0;
            let impuestoTotal = 0;

            document.querySelectorAll('.producto-row').forEach(row => {
                const precio = parseFloat(row.querySelector('.precio-venta').value) || 0;
                const descuento = parseFloat(row.querySelector('.descuento').value) || 0;
                let cantidadTotal = 0;

                row.querySelectorAll('.cantidad-tienda').forEach(input => {
                    cantidadTotal += parseFloat(input.value) || 0;
                });

                const subtotal = cantidadTotal * precio;
                const impuesto = subtotal * TAX_RATE;
                impuestoTotal += impuesto;
                total += subtotal + impuesto - descuento;
            });

            document.getElementById('impuesto-total').value = impuestoTotal.toFixed(2);
            document.getElementById('total').value = total.toFixed(2);
        }

        function validateForm() {
            let valid = true;
            document.querySelectorAll('.producto-row').forEach(row => {
                const select = row.querySelector('.producto-select');
                let stocks = {};
                try {
                    stocks = JSON.parse(select.options[select.selectedIndex].getAttribute('data-stocks'));
                } catch (e) {
                    console.error('Error parseando data-stocks:', e);
                }

                row.querySelectorAll('.cantidad-tienda').forEach(input => {
                    const tiendaId = input.name.match(/\[cantidades\]\[(\d+)\]/)[1];
                    const cantidad = parseFloat(input.value) || 0;
                    const stockDisponible = stocks[tiendaId] ? parseInt(stocks[tiendaId].cantidad) || 0 : 0;
                    if (cantidad > stockDisponible) {
                        alert(`La cantidad (${cantidad}) para la tienda ID ${tiendaId} excede el stock (${stockDisponible}).`);
                        valid = false;
                    }
                });

                const precio = parseFloat(row.querySelector('.precio-venta').value) || 0;
                if (precio <= 0) {
                    alert(`El precio de venta debe ser mayor a 0 para el producto ID ${select.value}.`);
                    valid = false;
                }
            });

            const tipoPago = document.getElementById('tipo_pago').value;
            const clienteId = document.getElementById('cliente_id').value;
            const total = parseFloat(document.getElementById('total').value) || 0;
            const montoPagado = parseFloat(document.getElementById('monto_pagado').value) || 0;

            if (total > montoPagado && !clienteId) {
                alert('Seleccione un cliente para ventas con saldo pendiente.');
                valid = false;
            }

            return valid;
        }

        document.addEventListener('change', e => {
            if (e.target.classList.contains('producto-select')) {
                updatePrecios();
                updateStocks();
            }
        });

        document.addEventListener('input', e => {
            if (e.target.classList.contains('cantidad-tienda') || e.target.classList.contains('descuento') || e.target.classList.contains('precio-venta')) {
                updateTotal();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            console.log('Inicializando precios y stock');
            updatePrecios();
            updateStocks();
            updateTotal();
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