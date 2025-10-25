<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Venda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-4">
    <h4>Editar Venda</h4>

    <form action="{{ route('vendas.update', $venda->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
          @foreach($clientes as $cliente)
            <option value="{{ $cliente->id }}" {{ $cliente->id == $venda->cliente_id ? 'selected' : '' }}>
              {{ $cliente->nome }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Veículo</label>
        <input type="text" name="veiculo" class="form-control" value="{{ $venda->veiculo }}" required>
      </div>

      <div class="mb-3">
        <label>Quantidade de Parcelas</label>
        <input type="number" name="qtd_parcelas" class="form-control" value="{{ $venda->qtd_parcelas }}" required>
      </div>

      <div class="mb-3">
        <label>Preço Total (R$)</label>
        <input type="number" step="0.01" name="preco_total" class="form-control" value="{{ $venda->preco_total }}" required>
      </div>

      <button type="submit" class="btn btn-success">Atualizar</button>
      <a href="{{ route('vendas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>

</body>
</html>
