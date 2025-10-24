<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index()
    {
        $Clientes = Cliente::get();
        return view('cliente.index');
    }

    public function create(Request $request)
    {
        return view('cliente.create');
    }

    public function read(Request $request)
    {
        $cliente = Cliente::find($request->id);
        return view('cliente.read', compact('cliente'));
    }

    public function store(Request $request)
    {
        $cliente = new Cliente();
        $cliente->nome = $request->nome;
        $cliente->email = $request->email;
        $cliente->cpf = $request->cpf;
        $cliente->telefone = $request->telefone;
        $cliente->estado = $request->estado;
        $cliente->cidade = $request->cidade;
        $cliente->cep = $request->cep;
        $cliente->save();

        return redirect()->route('cliente lista')
        ->with ('Cliente criado!');
    }

    public function show(Request $request)
    {
        $cliente = Cliente::find($request->id);
        return view('cliente.show', compact('cliente'));
    }

    public function edit(Request $request)
    {
        $cliente = Cliente::find($request->id);
        return view('cliente.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::find($request->id);
        $cliente->nome = $request->nome;
        $cliente->email = $request->email;
        $cliente->cpf = $request->cpf;
        $cliente->telefone = $request->telefone;
        $cliente->estado = $request->estado;
        $cliente->cidade = $request->cidade;
        $cliente->cep = $request->cep;
        $cliente->save();

        $cliente->update($request->all());

        return redirect()->route('cliente lista')
        ->with ('Cliente atualizado!');
    }

     public function destroy(Request $request)
    {
        $cliente = Cliente::find($request->id)->delete();
        return view('cliente.edit', compact('cliente'))
        ->with ('Cliente deletado!');
    }

}
