<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastrar Cliente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Cadastrar Novo Cliente</h4>

    <!-- Botão para voltar à lista -->
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary mb-3">Voltar</a>

    <!-- Formulário de criação -->
    <form action="{{ route('clientes.store') }}" method="POST">
      @csrf <!-- Token obrigatório de segurança -->

      <div class="mb-3">
        <label for="nome" class="form-label">Nome:</label>
        <input type="text" name="nome" id="nome" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail:</label>
        <input type="email" name="email" id="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="cpf" class="form-label">CPF:</label>
        <input type="text" name="cpf" id="cpf" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="telefone" class="form-label">Telefone:</label>
        <input type="text" name="telefone" id="telefone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="estado" class="form-label">Estado:</label>
        <input type="text" name="estado" id="estado" class="form-control">
      </div>

      <div class="mb-3">
        <label for="cidade" class="form-label">Cidade:</label>
        <input type="text" name="cidade" id="cidade" class="form-control">
      </div>

      <div class="mb-3">
        <label for="cep" class="form-label">CEP:</label>
        <input type="text" name="cep" id="cep" class="form-control">
      </div>

      <button type="submit" class="btn btn-success">Salvar</button>
    </form>
  </div>

</body>
</html>

/**
 *
 *
 * DESCRIÇÃO:esse arquivo serve para o cadastro de novos clientes no sistema web. Essa mesma lógica vai ser aplicada
* para o cadastro dos usuários e das vendas, só que adaptando os campos de acordo com a tabela
 * 
 *
 * CONTEÚDO PRINCIPAL: Formulário HTML para cadastro de clientes. Como a tabela de clientes
 * possui os 7 campos, a intenção foi usar todos eles no formulário.
 * 
 * FUNCIONALIDADES:
 * - O formulário envia os dados para a rota:
 *   → {{ route('clientes.store') }}
 *   usando o método HTTP POST.
 * - A diretiva @csrf gera automaticamente o token de segurança,
 *   evitando ataques CSRF (Cross-Site Request Forgery).
 *
 * 

 