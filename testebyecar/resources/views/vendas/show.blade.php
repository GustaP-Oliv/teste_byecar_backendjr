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
    <h4>Inserir vendas</h4>
    <a href="{{route(vendas criar)}}" class="btn btn-success btn btn-sn">Voltar</a>

    <div class="form-group">
        <label for="cliente">cliente</label>
        <input type="text" class="form-control" name="cliente" placeholder="cliente" value="{{$venda->cliente }}" disabled>
    </div>

    <div class="form-group">
        <label for="email">Veículo</label>
        <input type="veículo" class="form-control" name="veículo" placeholder="veículo" value="{{$venda->veículo }}" disabled>
    </div>
    <div class="form-group">
        <label for="qtd de parcelas">qtd de parcelas</label>
        <input type="text" class="form-control" name="qtd de parcelas" placeholder="qtd de parcelas" value="{{$venda->qtd_de_parcelas }}" disabled>
    </div>
    <div class="form-group">
        <label for="Preço total">Preço total</label>
        <input type="text" class="form-control" name="Preço total" placeholder="Preço total" value="{{ $venda->Preco_total }}" disabled>
    </div>  
    <div>
    <div/div>        

</body>
</html>