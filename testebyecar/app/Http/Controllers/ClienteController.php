<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

//esse controlador vai ser responsável pelas ações relacionadas aos clientes
class ClienteController extends Controller
{

    // Criar Cliente
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clientes',
            'cpf' => 'required|string|max:14|unique:clientes',
            'telefone' => 'required|string|max:15',
            'estado' => 'required|string|max:2',
            'cidade' => 'required|string|max:100',
            'cep' => 'required|string|max:9',
        ]);
        Cliente::create($request->all());
       
        return redirect()->route('clientes.index')
        ->with ('Cliente criado com sucesso!');

    }

    //criar novo cliente
    public function create()
    {
        return view('clientes.create');
    }

    // Listar Cliente
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }


    // Atualizar Cliente
    public function update(Request $request, Cliente $cliente)
    {
        
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:clientes,email,' . $cliente->id,
            'cpf' => 'required|string|max:14|unique:clientes,cpf,' . $cliente->id,
            'telefone' => 'required|string|max:15',
            'estado' => 'required|string|max:2',
            'cidade' => 'required|string|max:100',
            'cep' => 'required|string|max:9',
        ]);
        $cliente->update($request->all());
        return redirect()->route('clientes.index')
        ->with('Cliente atualizado com sucesso!'); }
        
    // Deletar Cliente
    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return redirect()->route('clientes.index')
        ->with('Cliente deletado com sucesso!');
}
}