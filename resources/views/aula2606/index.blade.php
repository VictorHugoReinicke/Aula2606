<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Documento</title>
</head>
<body>
<a href="{{ route('aula2606.create') }}">Cadastrar novo</a>
<table>
    <tr>
        <th>id</th>
        <th>descrição</th>
        <th>prioridade</th>
        <th>prazo</th>
        <th>criação</th>
        <th>mostrar</th>
        <th>alterar</th>
        <th>excluir</th>
    </tr>
    @foreach ($info as $item )
    <tr style="color: {{ $item->cor }}">
        <td>{{ $item->id }}</td>
        <td>{{ $item->descricao}}</td>
        <td>{{ $item->prioridade}}</td>
        <td>{{ $item->prazo}}</td>
        <td>{{ $item->criacao }}</td>
        <td><a href="{{ route('aula2606.show', $item->id) }}"><button>Mostrar</button></a></td>
        <td><a href="{{ route('aula2606.edit', $item->id) }}"><button>Editar</button></a></td>
        <td>
                <form action="{{route('aula2606.destroy', $item->id)}}" method="post" name="delete">
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" name="envia">Deletar</button>
                </form>
        </td>
    </tr>
    @endforeach
</table>


</body>
</html>
