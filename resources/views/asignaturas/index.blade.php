<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Listado de Asignaturas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Asignaturas</h1>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    <h2>Crear nueva asignatura</h2>
    <form method="POST" action="{{ route('asignaturas.crear') }}">
        @csrf
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>
        <label>Nivel:</label><br>
        <input type="text" name="nivel" required><br>
        <button type="submit">Crear</button>
    </form>

    <h2>Listado completo</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Nivel</th>
                <th>Creado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asignaturas as $a)
            <tr>
                <td>{{ $a->id }}</td>
                <td>{{ $a->nombre }}</td>
                <td>{{ $a->nivel }}</td>
                <td>{{ $a->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
