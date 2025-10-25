<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Cliente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Editar Cliente</h4>

    <!-- Botão para voltar -->
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary mb-3">Voltar</a>

    <!-- Formulário de edição -->
    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
      @csrf
      @method('PUT') <!-- Laravel entende que isso é uma atualização -->

      <div class="mb-3">
        <label for="nome" class="form-label">Nome:</label>
        <input type="text" name="nome" id="nome" class="form-control" value="{{ $cliente->nome }}" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail:</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ $cliente->email }}" required>
      </div>

      <div class="mb-3">
        <label for="cpf" class="form-label">CPF:</label>
        <input type="text" name="cpf" id="cpf" class="form-control" value="{{ $cliente->cpf }}" required>
      </div>

      <div class="mb-3">
        <label for="telefone" class="form-label">Telefone:</label>
        <input type="text" name="telefone" id="telefone" class="form-control" value="{{ $cliente->telefone }}" required>
      </div>

      <div class="mb-3">
        <label for="estado" class="form-label">Estado:</label>
        <input type="text" name="estado" id="estado" class="form-control" value="{{ $cliente->estado }}">
      </div>

      <div class="mb-3">
        <label for="cidade" class="form-label">Cidade:</label>
        <input type="text" name="cidade" id="cidade" class="form-control" value="{{ $cliente->cidade }}">
      </div>

      <div class="mb-3">
        <label for="cep" class="form-label">CEP:</label>
        <input type="text" name="cep" id="cep" class="form-control" value="{{ $cliente->cep }}">
      </div>

      <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
  </div>

</body>
</html>
