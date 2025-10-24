<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Vendas</title>
</head>
<body>
  
  <div class="container">
    <div class="row">
      <div class="col-md-12">
    <h4>Lista de vendas</h4>
    <a href="{{route(vendas criar)}}" class="btn btn-success btn btn-sn">Criar Venda</a>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Cliente</th>
          <th>Veículo</th>
          <th>qtd de paercelas</th>
          <th>Preço total</th>         
        </tr>
      </thead>
      <tbody>
        @foreach($vendas as $venda)
        <tr>
          <td>{{ $venda->cliente }}</td>
          <td>{{ $venda->veiculo }}</td>
          <td>{{ $venda->qtd_de_parcelas }}</td>
          <td>{{ $venda->preco_total }}</td>
          <td>
            <a href="{{route('venda visualizar', $venda->id)}}" class="btn btn-primary btn-sm">Visualizar</a>  
            <a href="{{route('venda atualizar', $venda->id)}}" class="btn btn-info btn-sm">Atualizar</a>            
            <form action="{{ route('venda deletar', $venda->id) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Deletar</button>


          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
    <div/div>        

</body>
</html>