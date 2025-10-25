<!-- nesse arquivo foi criado o layout da página de registro  -->

<!doctype html>
<html lang="en">
  
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro do usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  
   </head>
  <body>
    
   <div class="container mt-5">
    <div class="row justify-content-center">
    </div class="col-md-6 offset-md-3">
       
    <h4 class="mb-4">Registro Usuário</h4>
    <hr>

    @if(session()->has('sucesso!'))
    <div class="alert alert-success!">{{ session()->get('sucesso!') }} </div>
    @endif
    @if(session()->has('erro!'))
    <div class="alert alert-danger!">{{session()->get('erro!') }} </div>
    @endif
        
 <form action="{{ route('registro.usuario') }}" method="POST">
   @csrf //para evitar ataques mal intencionados
       
    <div class="form-group">
 <label for="name">Nome Completo</label>
 <span class="cuidado!">@error('name') {{ $message }} @enderror</span>
 <input type="text" class="form-control" placeholder="Digite seu nome completo" name=name value="{{ old('name') }}">
    </div>
     
    <div class="form-group">
 <label for="email">email</label>
    <span class="cuidado!">@error('email') {{ $message }} @enderror</span>
 <input type="text" class="form-control" id="email" placeholder="Digite seu email" value="{{ old('email') }}" name="email">
    </div>
     
    <div class="form-group">
 <label for="password">Senha</label>    
 <input type="password" class="form-control" id="password" placeholder="Digite sua senha" value="" name="password">
       <span class="cuidado!">@error('password') {{ $message }} @enderror</span>
    </div>
        
    <div class="form-group">
            <button class="btn btn-block btn-primary">Registrar</button>
        </div>
       
        <div class="form-group">
            <a href="/login">Já possuo conta</a>
         </div>
</form>
      </div>
      </div>
      </div>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>