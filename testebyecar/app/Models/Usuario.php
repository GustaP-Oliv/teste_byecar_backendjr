<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//a classe cliente vai representar a tabela cliente no mysql. cada instância vai ser uma coluna
class Usuario extends Model
{//o protected fillable define quais compos podem ser preenchidos em massa
    protected $fillable = [
        'nome', 'email', 'cpf', 'telefone', 'estado', 'cidade', 'cep'
    ];
}
