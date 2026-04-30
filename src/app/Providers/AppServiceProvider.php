<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Categoria;
use Illuminate\Support\ServiceProvider;
//use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view) {
            $listaCategorias = Categoria::orderBy('nome_categoria')->get();

            //dd($listaCategorias);

            $view->with('lista', $listaCategorias);
        });    
    }
}
