<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conciliaciones Bancarias</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h2>Reporte de Conciliaciones Bancarias</h2>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Banco</th>
                <th>N° Cuenta</th>
                <th>Saldo Libros</th>
                <th>Saldo Banco</th>
                <th>Observaciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($conciliaciones as $c)
                <tr>
                    <td>{{ $c->fecha }}</td>
                    <td>{{ $c->cuenta->nombre_banco ?? '-' }}</td>
                    <td>{{ $c->cuenta->numero_cuenta ?? '-' }}</td>
                    <td>${{ number_format($c->saldo_libros, 2) }}</td>
                    <td>${{ number_format($c->saldo_banco, 2) }}</td>
                    <td>{{ $c->observaciones }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
