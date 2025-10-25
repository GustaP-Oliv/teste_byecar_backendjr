<!-- nesse arquivo foi criado o layout da página de login -->

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login de Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <div class="container mt-5">
    <div class="row justify-content-center">
    
      <h4 class="mb-4">Login de Usuário</h4>
    <hr>

    @if (session('falha'))
        <div class="alert alert-danger">
            {{ session('falha') }}
        </div>
    @endif
   
 <form action ="{{ route('login.usuario') }}" method="POST">
    @csrf
     
    <div class="form-group">
 <label for="email">email</label>
 <input type="text" class="form-control" id="email" placeholder="Digite seu email" value=""
 name="email" value="{{ old('email') }}">
     <span class="cuidado!">@error('email') {{ $message }} @enderror</span>
    </div>

     <div class="form-group">
 <label for="password">Senha</label>
 <input type="password" class="form-control" id="password" placeholder="Digite sua senha" name= "password" value="">
     <span class="cuidado!">@error('password') {{ $message }} @enderror</span>
    </div>

        <div class="form.group">
            <button class="btn btn-block btn-primary">Logar</button>
        </div>
       
        <div class="form-group">
            <a href="/registro">Não possui conta? Registre-se</a>
        </div>
</form>
    </div>
    </div>
  </div>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>

</html>