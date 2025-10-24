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
    <h4>Criar clientes</h4>
    <a href="{{route(clientes criar)}}" class="btn btn-success btn btn-sn">Voltar</a>
    
    <form action="" method="POST">
    <div class="form-group">
        <label for="nome">Nome</label>
        <input type="text" class="form-control" name="nome" placeholder="Nome">
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" name="email" placeholder="Email">
    </div>
    <div class="form-group">
        <label for="cpf">CPF</label>
        <input type="text" class="form-control" name="cpf" placeholder="CPF">
    </div>
    <div class="form-group">
        <label for="telefone">Telefone</label>
        <input type="text" class="form-control" name="telefone" placeholder="Telefone">
    </div>
    <div class="form-group">
        <label for="estado">Estado</label>
        <input type="text" class="form-control" name="estado" placeholder="Estado">
    </div>
    <div class="form-group">
        <label for="cidade">Cidade</label>
        <input type="text" class="form-control" name="cidade" placeholder="Cidade">
    </div>
    <div class="form-group">
        <label for="cep">CEP</label>
        <input type="text" class="form-control" name="cep" placeholder="CEP">
    </div>
    <button type="submit" class="btn btn-primary">Salvar</button>
    </form>
    
    
    <div/div>        

</body>
</html>