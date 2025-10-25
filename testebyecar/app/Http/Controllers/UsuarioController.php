<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

// controller responsável por gerenciar as ações para o modelo Usuario
class UsuarioController extends Controller
{
    // Listar
    public function index()
    {
        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    // Formulário de criação
    public function create()
    {
        return view('usuarios.create');
    }

    // Criar
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'email' => 'required|email|unique:usuarios',
            'cpf' => 'required|unique:usuarios',
            'telefone' => 'required',
            'estado' => 'required',
            'cidade' => 'required',
            'cep' => 'required',
        ]);

        Usuario::create($request->all());
        return redirect()->route('usuarios.index')->with('success', 'Usuário criado com sucesso!');
    }

    // Editar
    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    // Atualizar
    public function update(Request $request, Usuario $usuario)
    {
        $usuario->update($request->all());
        return redirect()->route('usuarios.index')->with('success', 'Usuário atualizado com sucesso!');
    }

    // Deletar
    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuário excluído com sucesso!');
    }
}
