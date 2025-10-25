<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Criar Usuário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Novo Usuário</h4>

    <form action="{{ route('usuarios.store') }}" method="POST">
      @csrf

      <!-- Campos -->
      <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>CPF</label>
        <input type="text" name="cpf" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Telefone</label>
        <input type="text" name="telefone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Estado</label>
        <input type="text" name="estado" class="form-control" maxlength="2" required>
      </div>

      <div class="mb-3">
        <label>Cidade</label>
        <input type="text" name="cidade" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>CEP</label>
        <input type="text" name="cep" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-success">Salvar</button>
      <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
  </div>

</body>
</html>
