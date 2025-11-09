<table>
    <thead>
        <tr>
            <th colspan="5">Movimientos Bancarios</th>
        </tr>
        <tr>
            <th>Fecha</th>
            <th>Banco</th>
            <th>Monto</th>
            <th>Tipo</th>
            <th>Descripción</th>
        </tr>
    </thead>
    <tbody>
        @foreach($movimientos as $m)
            <tr>
                <td>{{ \Carbon\Carbon::parse($m->fecha)->format('d/m/Y') }}</td>
                <td>{{ $m->cuenta->nombre_banco ?? '-' }}</td>
                <td>{{ $m->monto }}</td>
                <td>{{ $m->tipo }}</td>
                <td>{{ $m->descripcion }}</td>
            </tr>
        @endforeach
    </tbody>

    <thead>
        <tr>
            <th colspan="5">Conciliaciones Bancarias</th>
        </tr>
        <tr>
            <th>Fecha</th>
            <th>Banco</th>
            <th>Saldo Libros</th>
            <th>Saldo Banco</th>
            <th>Observaciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($conciliaciones as $c)
            <tr>
                <td>{{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') }}</td>
                <td>{{ $c->cuenta->nombre_banco ?? '-' }}</td>
                <td>{{ $c->saldo_libros }}</td>
                <td>{{ $c->saldo_banco }}</td>
                <td>{{ $c->observaciones }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
