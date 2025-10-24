<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Usuários</title>
</head>
<body>
  
  <div class="container">
    <div class="row">
      <div class="col-md-12">
    <h4>Lista de Usuários</h4>
    <a href="{{route(usuarios criar)}}" class="btn btn-success btn btn-sn">Criar Usuário</a>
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
        @foreach($usuarios as $usuario)
        <tr>
          <td>{{ $usuario->nome }}</td>
          <td>{{ $usuario->email }}</td>
          <td>{{ $usuario->cpf }}</td>
          <td>{{ $usuario->telefone }}</td>
          <td>{{ $usuario->estado }}</td>
          <td>{{ $usuario->cidade }}</td>
          <td>{{ $usuario->cep }}</td>
          <td>
            <a href="{{route('usuario visualizar', $usuario->id)}}" class="btn btn-primary btn-sm">Visualizar</a>
            <a href="{{route('usuario deletar', $usuario->id)}}" class="btn btn-danger btn-sm">Deletar</a>  
            <a href="{{route('usuario atualizar', $usuario->id)}}" class="btn btn-info btn-sm">Atualizar</a>
            <form action="{{ route('usuario deletar', $usuario->id) }}" method="POST" style="display:inline;">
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