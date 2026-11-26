<h1>{{ $titulo }}</h1>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Plataforma</th>
        <th>Precio</th>
    </tr>
    @forelse ($videojuegos as $videojuego)
        <tr>
            <td>{{ $videojuego['id'] }}</td>
            <td>{{ $videojuego['nombre'] }}</td>
            <td>{{ $videojuego['plataforma'] }}</td>
            <td>{{ $videojuego['precio'] }} €</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">No hay videojuegos</td>
        </tr>
    @endforelse
</table>