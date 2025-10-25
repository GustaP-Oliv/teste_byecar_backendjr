<h3>Lista de Vendas</h3>
<a href="{{ route('vendas.create') }}" class="btn btn-success">Registrar Venda</a>
<table class="table">
  <thead>
    <tr>
      <th>Cliente</th>
      <th>Veículo</th>
      <th>Parcelas</th>
      <th>Preço Total</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($vendas as $venda)
      <tr>
        <td>{{ $venda->cliente->nome }}</td>
        <td>{{ $venda->veiculo }}</td>
        <td>{{ $venda->qtd_parcelas }}</td>
        <td>R$ {{ number_format($venda->preco_total, 2, ',', '.') }}</td>
        <td>
          <a href="{{ route('vendas.edit', $venda->id) }}" class="btn btn-info btn-sm">Editar</a>
          <form action="{{ route('vendas.destroy', $venda->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
