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
    <h4>Criar usuários</h4>
    <a href="{{route(usuarios criar)}}" class="btn btn-success btn btn-sn">Voltar</a>
    <div class="form-group">
        <label for="nome">Nome</label>
        <input type="text" class="form-control" name="nome" placeholder="Nome" value="{{$usuario->nome }}" disabled>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" name="email" placeholder="Email" value="{{$usuario->email }}" disabled>
    </div>
    <div class="form-group">
        <label for="cpf">CPF</label>
        <input type="text" class="form-control" name="cpf" placeholder="CPF" value="{{$usuario->cpf }}" disabled>
    </div>
    <div class="form-group">
        <label for="telefone">Telefone</label>
        <input type="text" class="form-control" name="telefone" placeholder="Telefone" value="{{ $usuario->telefone }}" disabled>
    </div>  
    <div class="form-group">
        <label for="estado">Estado</label>
        <input type="text" class="form-control" name="estado" placeholder="Estado" value="{{ $usuario->estado }}" disabled>
    </div>
    <div class="form-group">
        <label for="cidade">Cidade</label>
        <input type="text" class="form-control" name="cidade" placeholder="Cidade" value="{{ $usuario->cidade }}" disabled>
    </div>
    <div class="form-group">
        <label for="cep">CEP</label>
        <input type="text" class="form-control" name="cep" placeholder="CEP" value="{{ $usuario->cep }}" disabled>  
    </div>
    <div>
    <div/div>        

</body>
</html>