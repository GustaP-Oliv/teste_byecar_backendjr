<!doctype html>
<html lang="en">
 
<!-- nesse arquivo foi criado o layout do painel onde vão aparecer as CRUDS -->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel Administrativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  
  </head>
  
  <body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Painel Administrativo</a>
        <div>
          
          <a href="{{ route('logout') }}" class="btn btn-danger">Sair</a>
          <a href="{{ route('clientes.index') }}" class="btn btn-primary">Criar Cliente</a>
          <a href="{{ route('clientes.index') }}" class="btn btn-primary">Gerenciar Clientes</a>
<a href="{{ route('usuarios.index') }}" class="btn btn-primary">Gerenciar Usuários</a>
<a href="{{ route('vendas.index') }}" class="btn btn-primary">Gerenciar Vendas</a>


        </div>  
      </div>
    </nav>

    {{-- Visuaalização das CRUDS --}}
    <div class="container mt-4">
     @yield('conteúdo')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
  </body>
</html>


        