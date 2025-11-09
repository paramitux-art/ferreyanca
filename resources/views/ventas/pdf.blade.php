<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Venta #{{ $venta->id }}</title>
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
    <h1>Venta No. {{ $venta->id }}</h1>

    <h3>Datos Básicos</h3>
    <div class="row">
        <div class="col-md-6">
            <p><strong>Cliente:</strong> {{ $venta->cliente ? $venta->cliente->persona->razon_social : 'Sin cliente' }}</p>
            <p><strong>Fecha y Hora:</strong> {{ $venta->fecha_hora->format('d-m-Y H:i') }}</p>
            <p><strong>Número de Recibo:</strong> {{ $venta->numero_comprobante ?? 'N/A' }}</p>
            <p><strong>Tipo de Pago:</strong> {{ ucfirst($venta->tipo_pago) }}</p>
        </div>
        <div class="col-md-6">
            <p><strong>Tienda:</strong> {{ $venta->tienda ? $venta->tienda->nombre : 'Sin tienda' }}</p>
            <p><strong>Impuesto:</strong> {{ number_format($venta->impuesto, 2) }}</p>
            <p><strong>Total:</strong> {{ number_format($venta->total, 2) }}</p>
            <p><strong>Monto Pagado:</strong> {{ number_format($venta->monto_pagado, 2) }}</p>
            <p><strong>Saldo Pendiente:</strong> {{ number_format($venta->total - $venta->monto_pagado, 2) }}</p>
        </div>
    </div>

    <h3>Productos Vendidos</h3>
    @if ($venta->productos->isEmpty())
        <p>No hay productos registrados para esta venta.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Venta</th>
                    <th>Impuesto</th>
                    <th>Descuento</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($venta->productos as $producto)
                    <tr>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->pivot->cantidad }}</td>
                        <td>{{ number_format($producto->pivot->precio_venta, 2) }}</td>
                        <td>{{ number_format($producto->pivot->impuesto, 2) }}</td>
                        <td>{{ number_format($producto->pivot->descuento, 2) }}</td>
                        <td>{{ number_format(($producto->pivot->cantidad * $producto->pivot->precio_venta) + $producto->pivot->impuesto - $producto->pivot->descuento, 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="text-right"><strong>Total</strong></td>
                    <td class="text-right"><strong>{{ number_format($venta->total, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    @endif

    <h3>Pagos Realizados</h3>
    @if ($venta->ingresos->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Método de Pago</th>
                    <th>Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($venta->ingresos as $ingreso)
                    <tr>
                        <td>{{ $ingreso->id }}</td>
                        <td>{{ \Carbon\Carbon::parse($ingreso->fecha)->format('d-m-Y') }}</td>
                        <td>{{ $ingreso->metodo_pago }}</td>
                        <td class="text-right">{{ number_format($ingreso->monto, 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-right"><strong>Total Pagado</strong></td>
                    <td class="text-right"><strong>{{ number_format($venta->monto_pagado, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    @else
        <p>No hay pagos registrados para esta venta.</p>
    @endif
</body>
</html>