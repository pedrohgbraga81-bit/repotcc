<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Produto;

class CardapioController extends Controller
{
    public function cardapio()
    {
        // Buscar categoria no banco para montar a lista de filtro
        $filtroCategoria = Categoria::where('status_categoria', 'ATIVO')
        ->orderBy('ordem_categoria')
        ->get();

        // Busca produtos ativos da categoria
        $listaProduto = Produto::with('CategoriaProduto')
        ->where('status_produto', 'ATIVO')
        ->orderBy('ordem_produto')
        ->get();
        
        //dd($listaProduto);

        return view('site.cardapio.cardapio', compact('filtroCategoria', 'listaProduto'));
    }

    public function showProduto($slug){
        
        $produto = Produto::with('CategoriaProduto')
        ->where('status_produto', 'ATIVO')
        ->where('slug_produto', $slug)
        ->firstOrFail();

        // dd($produto);

        return view('site.cardapio.produto', compact('produto'));
    }
}