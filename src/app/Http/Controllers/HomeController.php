<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class HomeController extends Controller
{
    public function home()
    {
        $listaCategoria = Categoria::where('status_categoria', 'ATIVO')
        ->orderBy('ordem_categoria')
        ->get();
        

        return view('site.home.home', compact('listaCategoria'));
    }
}