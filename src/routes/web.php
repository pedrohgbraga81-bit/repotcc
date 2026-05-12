<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\CardapioController;
use App\Http\Controllers\PedidosController;
use App\Http\Controllers\RegiaoController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/home/produto/{slug}', [HomeController::class, 'linkProduto'])->name('banner');

Route::get('/sobre', [SobreController::class, 'sobre'])->name('sobre');

// Página de Cardápio
Route::get('/cardapio', [CardapioController::class,'cardapio'])->name('cardapio.index');
// Submenu Cardápio
Route::get('/cardapio/categoria/{id}', [CardapioController::class, 'show'])->name('cardapio.categoria');
// Submenu Produto
Route::get('/produto/produto/{slug}', [CardapioController::class, 'showProduto'])->name('cardapio.produto');

Route::get('/pedidos', [PedidosController::class, 'pedidos'])->name('pedidos');

// Página de Região
Route::get('/regiao', [RegiaoController::class, 'regiao'])->name('regiao.index');
// Submenu Região
Route::get('/regiao/area/{id}', [RegiaoController::class, 'show'])->name('regiao.area');


Route::get('/contato', [ContatoController::class, 'contato'])->name('contato');