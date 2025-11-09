<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Movimientos Bancarios</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Reporte de Movimientos Bancarios</h2>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Banco</th>  
                <th>Tipo</th>
                <th>Monto</th>
                <th>Descripción</th>
                
            </tr>
        </thead>
        <tbody>
        @foreach ($movimientos as $m)
<tr>
    <td>{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y') }}</td>
    <td>{{ $m->cuenta->nombre_banco ?? '-' }}</td>
    <td>${{ number_format($m->monto, 2) }}</td>
    <td>{{ $m->tipo }}</td>
    <td>{{ $m->descripcion }}</td>
</tr>
@endforeach

        </tbody>
    </table>
</body>
</html>
