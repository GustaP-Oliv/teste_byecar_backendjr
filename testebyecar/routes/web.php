<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Testebyecar; # importa o controlador testebyecar
Route::view('/', 'welcome');

Route ::get('/login', [Testebyecar::class, 'login']);
Route ::get('/registro', [Testebyecar::class, 'registro']);
Route::post('/registro-usuario', [Testebyecar::class, 'registrousuario'])->name('registro.usuario'); # Rota para receber dados do html 
Route::post('/login-usuario', [Testebyecar::class, 'loginusuario'])->name('login.usuario'); 
Route::get('/dashboard', [Testebyecar::class, 'dashboard'])->name ('dashboard');
Route::get('/logout', [Testebyecar::class, 'logout'])->name('logout'); 


Route::get('/cliente', [Testebyecar::class, 'cliente']);
Route::post('/cliente-criar', [Testebyecar::class, 'clientecriar'])->name('cliente criar');
Route::get('/cliente-lista', [Testebyecar::class, 'clientelista'])->name('cliente lista');
Route::get('/cliente-visualizar/{id}', [Testebyecar::class, 'clientevisualizar'])->name('cliente visualizar');
Route::post('/cliente-atualizar/{id}', [Testebyecar::class, 'clienteatualizar'])->name('cliente atualizar');
Route::get('/cliente-deletar/{id}', [Testebyecar::class, 'clientedeletar'])->name('cliente deletar');


Route::get('/usuario', [Testebyecar::class, 'usuario']);
Route::post('/usuario-criar', [Testebyecar::class, 'usuariocriar'])->name('usuario criar');
Route::get('/usuario-lista', [Testebyecar::class, 'usuariolista'])->name('usuario lista');
Route::get('/usuario-visualizar/{id}', [Testebyecar::class, 'usuariovisualizar'])->name('usuario visualizar');
Route::post('/usuario-atualizar/{id}', [Testebyecar::class, 'usuarioatualizar'])->name('usuario atualizar');
Route::get('/usuario-deletar/{id}', [Testebyecar::class, 'usuariodeletar'])->name('usuario deletar');


Route::get('/venda', [Testebyecar::class, 'venda']);
Route::post('/venda-criar', [Testebyecar::class, 'vendacriar'])->name('venda criar');
Route::get('/venda-lista', [Testebyecar::class, 'vendalista'])->name('venda lista');
Route::get('/venda-visualizar/{id}', [Testebyecar::class, 'vendavisualizar'])->name('venda visualizar');
Route::post('/venda-atualizar/{id}', [Testebyecar::class, 'vendaatualizar'])->name('venda atualizar');
Route::get('/venda-deletar/{id}', [Testebyecar::class, 'vendadeletar'])->name('venda deletar');
