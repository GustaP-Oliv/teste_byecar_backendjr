<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuario = Usuario::get();
        return view('usuario.index');
    }

    public function create(Request $request)
    {
        return view('usuario.create');
    }

    public function read(Request $request)
    {
        $usuario = Usuario::find($request->id);
        return view('usuario.read', compact('usuario'));
    }

    public function store(Request $request)
    {
        $usuario = new Usuario();
        $usuario->nome = $request->nome;
        $usuario->email = $request->email;
        $usuario->cpf = $request->cpf;
        $usuario->telefone = $request->telefone;
        $usuario->estado = $request->estado;
        $usuario->cidade = $request->cidade;
        $usuario->cep = $request->cep;
        $usuario->save();

        return redirect()->route('usuario lista')
        ->with ('Usuário criado!');
    }

    public function show(Request $request)
    {
        $usuario = Usuario::find($request->id);
        return view('usuario.show', compact('usuario'));
    }

    public function edit(Request $request)
    {
        $usuario = Usuario::find($request->id);
        return view('usuario.edit', compact('usuario'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::find($request->id);
        $usuario->nome = $request->nome;
        $usuario->email = $request->email;
        $usuario->cpf = $request->cpf;
        $usuario->telefone = $request->telefone;
        $usuario->estado = $request->estado;
        $usuario->cidade = $request->cidade;
        $usuario->cep = $request->cep;
        $usuario->save();

        $usuario->update($request->all());

        return redirect()->route('usuario lista')
        ->with ('Usuário atualizado!');
    }

     public function destroy(Request $request)
    {
        $usuario = usuario::find($request->id)->delete();
        return view('usuario.edit', compact('usuario'))
        ->with ('Usuário deletado!');
    }

}
