<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venda;

class VendaController extends Controller
{
    public function index()
    {
        $vendas = Venda::get();
        return view('venda.index', compact('vendas'));
    }

    public function create(Request $request)
    {
        return view('venda.create');
    }

    public function store(Request $request)
    {
        $venda = new Venda();
        $venda->cliente = $request->cliente_id;
        $venda->veiculo = $request->veiculo_id;
        $venda->qtd_de_parcelas= $request->data_venda;
        $venda->preco_total = $request->valor;
        $venda->save();

        return redirect()->route('venda lista')
        ->with ('Venda criada!');
    }
}

