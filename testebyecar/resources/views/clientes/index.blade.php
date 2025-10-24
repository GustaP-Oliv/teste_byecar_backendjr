<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Clientes</title>
</head>
<body>
  
  <div class="container">
    <div class="row">
      <div class="col-md-12">
    <h4>Lista de Clientes</h4>
    <a href="{{route(clientes criar)}}" class="btn btn-success btn btn-sn">Criar Clientes</a>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Email</th>
          <th>CPF</th>
          <th>Telefone</th>
          <th>Estado</th>
          <th>Cidade</th>
          <th>CEP</th>
        </tr>
      </thead>
      <tbody>
        @foreach($Clientes as $cliente)
        <tr>
          <td>{{ $cliente->nome }}</td>
          <td>{{ $cliente->email }}</td>
          <td>{{ $cliente->cpf }}</td>
          <td>{{ $cliente->telefone }}</td>
          <td>{{ $cliente->estado }}</td>
          <td>{{ $cliente->cidade }}</td>
          <td>{{ $cliente->cep }}</td>
          <td>
            <a href="{{route('cliente visualizar', $cliente->id)}}" class="btn btn-primary btn-sm">Visualizar</a>
            <a href="{{route('cliente deletar', $cliente->id)}}" class="btn btn-danger btn-sm">Deletar</a>  
            <a href="{{route('cliente atualizar', $cliente->id)}}" class="btn btn-info btn-sm">Atualizar</a>
            <form action="{{ route('cliente deletar', $cliente->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Deletar</button>

          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div/div>        

</body>
</html>