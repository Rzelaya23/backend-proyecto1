<p>Hola <strong>{{ $data['cliente'] }}</strong>,</p>

<div class="details">
    <p><strong>Fecha de Compra:</strong> {{ now()->format('d/m/Y') }}</p>
    <p><strong>Correo Electrónico:</strong> {{ $data['recipient_email'] }}</p>
    <p><strong>Número de Orden:</strong> #{{ rand(1000, 9999) }}</p>
    <p><strong>Método de Pago:</strong> Tarjeta de Crédito</p>
    <p><strong>Estado del Pago:</strong> Completado</p>
</div>

<table>
    <thead>
    <tr><th>Producto</th><th>Total</th></tr>
    </thead>
    <tbody>
    <tr>
        <td>{{ $data['item'] }}</td>
        <td>{{ $data['total'] }}</td>
    </tr>
    </tbody>
</table>
