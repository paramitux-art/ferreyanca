@extends('template')

@section('title', 'Editar Venta No. ' . $venta->id)

@push('css')
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/template.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Editar Venta No. {{ $venta->id }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ventas.update', $venta->id) }}" method="POST" onsubmit="updateTotal(); return validateForm();">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cliente_id">Cliente</label>
                        <select name="cliente_id" id="cliente_id" class="form-control">
                            <option value="" {{ old('cliente_id', $venta->cliente_id) === null ? 'selected' : '' }}>Seleccione un cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id', $venta->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->persona->razon_social }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="datetime-local" name="fecha_hora" class="form-control" value="{{ $venta->fecha_hora->toDateTimeLocalString() }}" required>
                    </div>
                    <div class="form-group">
                        <label>Número de Comprobante</label>
                        <input type="text" name="numero_comprobante" class="form-control" value="{{ old('numero_comprobante', $venta->numero_comprobante) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Comprobante</label>
                        <select name="comprobante_id" class="form-control">
                            <option value="" {{ old('comprobante_id', $venta->comprobante_id) === null ? 'selected' : '' }}>Sin comprobante</option>
                            @foreach ($comprobantes as $comprobante)
                                <option value="{{ $comprobante->id }}" {{ old('comprobante_id', $venta->comprobante_id) == $comprobante->id ? 'selected' : '' }}>
                                    {{ $comprobante->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tipo de Pago</label>
                        <select name="tipo_pago" id="tipo_pago" class="form-control" required>
                            <option value="contado" {{ old('tipo_pago', $venta->tipo_pago) == 'contado' ? 'selected' : '' }}>Contado</option>
                            <option value="credito" {{ old('tipo_pago', $venta->tipo_pago) == 'credito' ? 'selected' : '' }}>Crédito</option>
                        </select>
                    </div>
                </div>
            </div>

            <h3>Productos</h3>
            <div id="productos">
                @foreach ($venta->detalles as $index => $detalle)
                    <div class="row producto-row mt-2">
                        <div class="col-md-3">
                            <label>Producto</label>
                            <select name="productos[{{ $index }}][producto_id]" class="form-control producto-select" required>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}"
                                            {{ $detalle->producto_id == $p->id ? 'selected' : '' }}
                                            data-stocks='{{ json_encode($stocks[$p->id] ?? []) }}'>
                                        {{ $p->nombre }}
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
                                               name="productos[{{ $index }}][cantidades][{{ $tienda->id }}]"
                                               class="form-control cantidad-tienda"
                                               min="0"
                                               value="{{ $detalle->tiendas->where('tienda_id', $tienda->id)->first()->cantidad ?? 0 }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label>Precio Venta</label>
                            <input type="number"
                                   name="productos[{{ $index }}][precio_venta]"
                                   class="form-control precio-venta"
                                   step="0.01"
                                   value="{{ $detalle->precio_venta }}"
                                   required>
                        </div>
                        <div class="col-md-2">
                            <label>Descuento</label>
                            <input type="number"
                                   name="productos[{{ $index }}][descuento]"
                                   class="form-control descuento"
                                   step="0.01"
                                   value="{{ $detalle->descuento ?? 0 }}">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger mt-4" onclick="removeProducto(this)">X</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-secondary mt-2" onclick="addProducto()">Añadir Producto</button>

            <input type="hidden" name="impuesto" id="impuesto-total" value="{{ $venta->impuesto }}">

            <div class="form-group mt-3">
                <label>Total</label>
                <input type="number" name="total" id="total" class="form-control" step="0.01" value="{{ $venta->total }}" required readonly>
            </div>
            <div class="form-group">
                <label>Monto Pagado</label>
                <input type="number" name="monto_pagado" id="monto_pagado" class="form-control" step="0.01" value="{{ $venta->monto_pagado }}">
            </div>

            <button type="submit" class="btn btn-primary mt-3">Actualizar Venta</button>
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
            // No agregamos producto automáticamente para respetar tu flujo
            updatePrecios();
            updateStocks();
            updateTotal();
        });
    </script>
@endpush