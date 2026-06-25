<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="{{ route('aula2606.index') }}">Index</a>
    <form action="{{ route('aula4.update', $item->id) }}" method="POST">
        @method('PUT')

        
                    <label for="descricao">Descrição:</label>
                    <input type="text" name="descricao" id="descricao" required value="{{ $item->descricao }}">
               
               <br>
                    <label for="prioridade">Prioridade:</label>
                    <input type="number" name="prioridade" id="prioridade" value="{{ $item->prioridade }}">
               <br>
               
                    <label for="cor">Cor:</label>
                    <input type="color" name="cor" id="cor" value="{{ $item->cor }}">
                <br>
                
                    <label for="prazo">Prazo:</label>
                    <input type="date" name="prazo" id="prazo" value="{{ $item->prazo }}">
            <br>
                    <button type="submit" name="envia">Enviar</button>
                


    </form>
</body>
</html>