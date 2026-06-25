<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Item {{ $especif->id }}</h1>

    <br>
    <a href="{{ route('aula2606.index') }}">Index</a>
    <a href="{{ route('aula2606.edit', $especif->id) }}">Editar</a>

    <table>
        <tr>
        <th>id</th>
        <th>descrição</th>
        <th>prioridade</th>
        <th>prazo</th>
        <th>criação</th>
    </tr>
    <tr style="color: {{ $especif->cor }}">
        <td>{{ $especif->id }}</td>
        <td>{{ $especif->descricao}}</td>
        <td>{{ $especif->prioridade}}</td>
        <td>{{ $especif->prazo}}</td>
        <td>{{ $especif->criacao }}</td>
    </tr>
    </table>
</body>
</html>