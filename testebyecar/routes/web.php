<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Testebyecar; 
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VendaController;


Route::view('/', 'welcome');
//rotas de autenticação
Route ::get('/login', [Testebyecar::class, 'login']);
Route ::get('/registro', [Testebyecar::class, 'registro']);
Route::post('/registro-usuario', [Testebyecar::class, 'registrousuario'])->name('registro.usuario'); # Rota para receber dados do html 
Route::post('/login-usuario', [Testebyecar::class, 'loginusuario'])->name('login.usuario'); 
Route::get('/logout', [Testebyecar::class, 'logout'])->name('logout'); 
Route::get('/dashboard', [Testebyecar::class, 'dashboard'])->name ('dashboard');

//Rotas para clientes, usuários e vendas

Route::resource('clientes', ClienteController::class);
Route::resource('usuarios', UsuarioController::class);
Route::resource('vendas', VendaController::class);

/**
 *
 * DESCRIÇÃO:
 * Nesse arquivo ficam todas as rotas. Essa rotas são responsáveis por direcionar
 * as requisições HTTP para os controladores corretos dentro da aplicação Laravel. Por exemplo,
 * quando um usuário acessar a página de login, a rota dessa página vai direcionar a requisição para
 * o método apropriado no controlador Testebyecar, que atua na autenticação dos usuários.
 * As rotas determinam quais controladores e métodos serão executados
 * quando o usuário acessar determinadas URLs no navegador.
 *
 * ESTRUTURA:
 * - Importa os controladores responsáveis por gerenciar as funcionalidades:
 *   • Testebyecar → Autenticação e painel principal
 *   • ClienteController → CRUD de clientes
 *   • UsuarioController → CRUD de usuários
 *   • VendaController → CRUD de vendas
 *
 * ROTAS DE AUTENTICAÇÃO, que são controladas por Testebyecar:
 * - GET  /login             → Exibe a tela de login
 * - GET  /registro          → Exibe a tela de registro
 * - POST /registro-usuario  → Processa o cadastro de novo usuário
 * - POST /login-usuario     → Autentica o usuário e cria a sessão
 * - GET  /logout            → Encerra a sessão do usuário
 * - GET  /dashboard         → Exibe o painel administrativo após login
 *
 * ROTAS DE CRUD (usando resource controllers):
 * - Route::resource('clientes', ClienteController::class);
 * - Route::resource('usuarios', UsuarioController::class);
 * - Route::resource('vendas',   VendaController::class);
 */