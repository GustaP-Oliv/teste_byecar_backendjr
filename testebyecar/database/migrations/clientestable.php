<?php
//
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nome', 100);
            $table->string('email', 100)->unique();
            $table->string('cpf', 15);
            $table->string('telefone', 15);
            $table->string('estado', 4);
            $table->string('cidade', 100);
            $table->string('cep', 10);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};

/**
* 
 * SOBRE AS CLASSES IMPORTADAS:
 *
 * 1️ Illuminate\Database\Migrations\Migration  
 *    -> Usada para todas as migrações de banco de dados no Laravel.  
 *      
 *
 * 2️ Illuminate\Database\Schema\Blueprint  
 *    -> Usada para definir a estrutura das tabelas no banco de dados
 *      
 *
 * 3️ Illuminate\Support\Facades\Schema  
 *    -> Usada para interação com bancos de dados, como por exemplo, na criação, modificação e exclusão de tabelas.
 *      
 * ===========================================================
 */
