<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venda;
use App\Models\Cliente;

// controller responsável por gerenciar as ações para o modelo Venda
class VendaController extends Controller
{
    // Listar vendas
    public function index()
    {
        $vendas = Venda::with('cliente')->get();
        return view('vendas.index', compact('vendas'));
    }

    // Formulário de criação
    public function create()
    {
        $clientes = Cliente::all(); // para o select
        return view('vendas.create', compact('clientes'));
    }

    // Criar
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'veiculo' => 'required|string',
            'qtd_parcelas' => 'required|integer|min:1',
            'preco_total' => 'required|numeric|min:0',
        ]);

        Venda::create($request->all());
        return redirect()->route('vendas.index')->with('success', 'Venda cadastrada com sucesso!');
    }

    // Editar
    public function edit(Venda $venda)
    {
        $clientes = Cliente::all();
        return view('vendas.edit', compact('venda', 'clientes'));
    }

    // Atualizar
    public function update(Request $request, Venda $venda)
    {
        $venda->update($request->all());
        return redirect()->route('vendas.index')->with('success', 'Venda atualizada com sucesso!');
    }

    // Deletar
    public function destroy(Venda $venda)
    {
        $venda->delete();
        return redirect()->route('vendas.index')->with('success', 'Venda excluída com sucesso!');
    }
}
