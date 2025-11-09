<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Compra #{{ $compra->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #2c3e50; }
        h3 { color: #34495e; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .row { display: flex; margin-bottom: 20px; }
        .col-md-6 { width: 50%; }
        p { margin: 5px 0; }
    </style>
</head>
<body>
    @php
        // Calcular Monto Pagado y Saldo Pendiente
        if ($compra->cuentasPorPagar && $compra->cuentasPorPagar->abonos->isNotEmpty()) {
            $montoPagado = $compra->cuentasPorPagar->abonos->sum('monto');
        } else {
            $montoPagado = $compra->egresos->sum('monto');
        }
        $saldoPendienteTotal = $compra->total - $montoPagado;
    @endphp

    <h1>Compra No. {{ $compra->id }}</h1>

    <h3>Datos Básicos</h3>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Proveedor:</strong> {{ $compra->proveedor ? $compra->proveedor->persona->razon_social : 'No asignado' }}</p>
            <p><strong>Fecha y Hora:</strong> {{ $compra->fecha_hora instanceof \Carbon\Carbon ? $compra->fecha_hora->format('d-m-Y H:i') : \Carbon\Carbon::parse($compra->fecha_hora)->format('d-m-Y H:i') }}</p>
            <p><strong>Número de Comprobante:</strong> {{ $compra->numero_comprobante }}</p>
            <p><strong>Tipo de Pago:</strong> {{ $compra->tipo_pago }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Tienda:</strong> {{ $compra->tienda ? $compra->tienda->nombre : 'No asignada' }}</p>
            <p><strong>Total:</strong> {{ number_format($compra->total, 2) }}</p>
            <p><strong>Monto Pagado:</strong> {{ $montoPagado > 0 ? number_format($montoPagado, 2) : 'No hay pagos registrados' }}</p>
            <p><strong>Saldo Pendiente:</strong> {{ $saldoPendienteTotal > 0 ? number_format($saldoPendienteTotal, 2) : 'No hay saldo pendiente' }}</p>
        </div>
    </div>

    <!-- Productos Comprados -->
    <h3>Productos Comprados</h3>
    @if ($compra->detalles->isEmpty())
        <p>No hay productos registrados para esta compra.</p>
    @else
        @php
            $totalSubtotales = $compra->detalles->sum(fn($detalle) => $detalle->cantidad * $detalle->precio);
            $impuesto = $compra->impuesto;
            $totalCompra = $totalSubtotales + $impuesto;
        @endphp
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($compra->detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->producto ? $detalle->producto->nombre : 'Producto no encontrado' }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ number_format($detalle->precio, 2) }}</td>
                        <td class="text-right">{{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-right"><strong>Total Subtotal</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalSubtotales, 2) }}</strong></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right"><strong>Impuesto</strong></td>
                    <td class="text-right"><strong>{{ number_format($impuesto, 2) }}</strong></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalCompra, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    @endif

    <!-- Pagos Realizados -->
    <h3>Pagos Realizados</h3>
    @if (($compra->cuentasPorPagar && $compra->cuentasPorPagar->abonos->isNotEmpty()) || $compra->egresos->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Método de Pago</th>
                    <th>Notas</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                @if ($compra->cuentasPorPagar && $compra->cuentasPorPagar->abonos->isNotEmpty())
                    @foreach ($compra->cuentasPorPagar->abonos as $abono)
                        <tr>
                            <td>{{ $abono->id }}</td>
                            <td>{{ \Carbon\Carbon::parse($abono->fecha)->format('d-m-Y') }}</td>
                            <td>{{ $abono->metodo_pago }}</td>
                            <td>{{ $abono->notas ?? 'Sin notas' }}</td>
                            <td class="text-right">{{ number_format($abono->monto, 2) }}</td>
                        </tr>
                    @endforeach
                @else
                    @foreach ($compra->egresos as $egreso)
                        <tr>
                            <td>{{ $egreso->id }}</td>
                            <td>{{ \Carbon\Carbon::parse($egreso->fecha)->format('d-m-Y') }}</td>
                            <td>{{ $egreso->metodo_pago ?? 'Efectivo' }} (Pago Inicial)</td>
                            <td>{{ $egreso->descripcion ?? 'Pago inicial de la compra' }}</td>
                            <td class="text-right">{{ number_format($egreso->monto, 2) }}</td>
                        </tr>
                    @endforeach
                @endif
                <tr>
                    <td colspan="4" class="text-right"><strong>Total Pagado</strong></td>
                    <td class="text-right"><strong>{{ number_format($montoPagado, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    @else
        <p>No hay abonos ni pagos iniciales registrados para esta compra.</p>
    @endif

</body>
</html>
