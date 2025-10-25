<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Editar Usuário</h4>

    <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" value="{{ $usuario->nome }}" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $usuario->email }}" required>
      </div>

      <div class="mb-3">
        <label>CPF</label>
        <input type="text" name="cpf" class="form-control" value="{{ $usuario->cpf }}" required>
      </div>

      <div class="mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control" value="{{ $usuario->telefone }}" required>
      </div>

      <div class="mb-3">
        <label>Estado</label>
        <input type="text" name="estado" class="form-control" value="{{ $usuario->estado }}" required>
      </div>

      <div class="mb-3">
        <label>Cidade</label>
        <input type="text" name="cidade" class="form-control" value="{{ $usuario->cidade }}" required>
      </div>

      <div class="mb-3">
        <label>CEP</label>
        <input type="text" name="cep" class="form-control" value="{{ $usuario->cep }}" required>
      </div>

      <button type="submit" class="btn btn-success">Atualizar</button>
      <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>

</body>
</html>
