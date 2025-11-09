<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Cuenta</th>
            <th>Tipo</th>
            <th>Monto</th>
            <th>Descripción</th>
        </tr>
    </thead>
    <tbody>
    @foreach($movimientos as $movimiento)
    <tr>
        <td>{{ $movimiento->id }}</td>
        <td>
            {{-- TEST PARA DEPURAR --}}
            {{ $movimiento->cuenta_bancaria_id }} |
            {{ optional($movimiento->cuenta)->nombre ?? 'cuenta null' }}
        </td>
        <td>{{ $movimiento->tipo }}</td>
        <td>{{ $movimiento->monto }}</td>
        <td>{{ $movimiento->fecha }}</td>
    </tr>
@endforeach

    </tbody>
</table>
