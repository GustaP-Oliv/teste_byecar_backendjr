<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lista de Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Lista de Clientes</h4>

    <!-- Botão para ir ao formulário de criação -->
    <a href="{{ route('clientes.create') }}" class="btn btn-success mb-3">Adicionar Novo Cliente</a>

    <!-- Exibe mensagem de sucesso, se houver -->
    @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Email</th>
          <th>CPF</th>
          <th>Telefone</th>
          <th>Estado</th>
          <th>Cidade</th>
          <th>CEP</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        @forelse($clientes as $cliente)
          <tr>
            <td>{{ $cliente->nome }}</td>
            <td>{{ $cliente->email }}</td>
            <td>{{ $cliente->cpf }}</td>
            <td>{{ $cliente->telefone }}</td>
            <td>{{ $cliente->estado }}</td>
            <td>{{ $cliente->cidade }}</td>
            <td>{{ $cliente->cep }}</td>
            <td>
              <!-- Botão de Editar -->
              <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-info btn-sm">Editar</a>

              <!-- Formulário para Deletar -->
              <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja deletar este cliente?')">
                  Deletar
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center">Nenhum cliente cadastrado.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</body>
</html>