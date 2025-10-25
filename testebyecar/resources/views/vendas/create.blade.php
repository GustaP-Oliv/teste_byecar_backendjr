<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Registrar Venda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Nova Venda</h4>

    <form action="{{ route('vendas.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
          <option value="">Selecione um cliente</option>
          @foreach($clientes as $cliente)
            <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Veículo</label>
        <input type="text" name="veiculo" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Quantidade de Parcelas</label>
        <input type="number" name="qtd_parcelas" class="form-control" min="1" required>
      </div>

      <div class="mb-3">
        <label>Preço Total (R$)</label>
        <input type="number" step="0.01" name="preco_total" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-success">Salvar</button>
      <a href="{{ route('vendas.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
  </div>

</body>
</html>
