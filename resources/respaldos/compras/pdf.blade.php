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
    <h1>Compra No. {{ $compra->id }}</h1>

    <h3>Datos Básicos</h3>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Proveedor:</strong> {{ $compra->proveedor ? $compra->proveedor->persona->razon_social : 'No asignado' }}</p>
            <p><strong>Fecha y Hora:</strong> {{ $compra->fecha_hora }}</p>
            <p><strong>Número de Comprobante:</strong> {{ $compra->numero_comprobante }}</p>
            <p><strong>Tipo de Pago:</strong> {{ $compra->tipo_pago }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Tienda:</strong> {{ $compra->tienda ? $compra->tienda->nombre : 'No asignada' }}</p>
            <p><strong>Total:</strong> {{ $compra->total }}</p>
            <p><strong>Monto Pagado:</strong> {{ number_format($montoPagado, 2) }}</p>
            <p><strong>Saldo Pendiente:</strong> {{ $saldoPendienteTotal > 0 ? number_format($saldoPendienteTotal, 2) : 'No hay saldo pendiente' }}</p>
        </div>
    </div>

    <!-- Productos Comprados -->
<h3>Productos Comprados</h3>
@if ($compra->detalles->isEmpty())
    <p>No hay productos registrados para esta compra.</p>
@else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th class="text-right">Precio Unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 1; @endphp
            @foreach ($compra->detalles as $detalle)
                <tr>
                    <td>{{ str_pad($i++, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $detalle->producto ? $detalle->producto->nombre : 'Producto no encontrado' }}</td>
                    <td class="text-right">{{ $detalle->cantidad }}</td>
                    <td class="text-right">{{ number_format($detalle->precio, 2) }}</td>
                    <td class="text-right">{{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-right"><strong>Total Subtotal</strong></td>
                <td class="text-right"><strong>{{ number_format($compra->detalles->sum(fn($detalle) => $detalle->cantidad * $detalle->precio), 2) }}</strong></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right"><strong>Impuesto</strong></td>
                <td class="text-right"><strong>{{ number_format($compra->impuesto, 2) }}</strong></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right"><strong>Total</strong></td>
                <td class="text-right"><strong>{{ number_format($compra->total, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>
@endif

<!-- Pago Inicial y Abonos -->
<h3>Pagos Realizados</h3>
@if ($compra->cuentasPorPagar->isNotEmpty() || $compra->egreso)
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Fecha</th>
                <th>Método de Pago</th>
                <th>Notas</th>
                <th class="text-right">Monto</th>
            </tr>
        </thead>
        <tbody>
            @php $contadorPago = 1; @endphp

            <!-- Pago inicial -->
            @if ($compra->egreso)
                <tr>
                    <td>{{ str_pad($contadorPago++, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ \Carbon\Carbon::parse($compra->egreso->fecha)->format('d-m-Y') }}</td>
                    <td>Efectivo (Pago Inicial)</td>
                    <td>Pago inicial de la compra</td>
                    <td class="text-right">{{ number_format($compra->egreso->monto, 2) }}</td>
                </tr>
            @endif

            <!-- Abonos -->
            @foreach ($compra->cuentasPorPagar->flatMap->abonos as $abono)
                <tr>
                    <td>{{ str_pad($contadorPago++, 2, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ \Carbon\Carbon::parse($abono->fecha)->format('d-m-Y') }}</td>
                    <td>{{ $abono->metodo_pago }}</td>
                    <td>{{ $abono->notas ?? 'Sin notas' }}</td>
                    <td class="text-right">{{ number_format($abono->monto, 2) }}</td>
                </tr>
            @endforeach

            <!-- Total Pagado -->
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