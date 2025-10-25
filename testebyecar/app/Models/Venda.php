<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//a classe venda vai representar a tabela venda no mysql. cada instância vai ser uma coluna na tabela
class Venda extends Model
{//o protected fillable define quais compos podem ser preenchidos em massa
    protected $fillable = [
        'cliente_id', 'veiculo', 'qtd_parcelas', 'preco_total'
    ];

    // Definindo o relacionamento com o modelo cliente, já que cada venda pertence a um cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}

