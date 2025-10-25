<h3>Lista de Usuários</h3>
<a href="{{ route('usuarios.create') }}" class="btn btn-success">Adicionar</a>
<table class="table">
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
    @foreach ($usuarios as $usuario)
      <tr>
        <td>{{ $usuario->nome }}</td>
        <td>{{ $usuario->email }}</td>
        <td>{{ $usuario->cpf }}</td>
        <td>{{ $usuario->telefone }}</td>
        <td>{{ $usuario->estado }}</td>
        <td>{{ $usuario->cidade }}</td>
        <td>{{ $usuario->cep }}</td>
        <td>
          <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-info btn-sm">Editar</a>
          <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
