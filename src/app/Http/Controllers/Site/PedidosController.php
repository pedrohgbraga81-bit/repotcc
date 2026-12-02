<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PedidosController extends Controller
{
    public function pedidos()
    {
        $pedidos = DB::table('tbl_vendas')
            ->select('id_venda', 'status_venda')
            ->orderByDesc('id_venda')
            ->paginate(10);

        $idsPedidos = $pedidos->getCollection()->pluck('id_venda');
        $itensPorPedido = collect();

        if ($idsPedidos->isNotEmpty()) {
            $itensPorPedido = DB::table('tbl_itens_venda as itens')
                ->join('tbl_produtos as produtos', 'itens.id_produto', '=', 'produtos.id_produto')
                ->whereIn('itens.id_venda', $idsPedidos)
                ->select('itens.id_venda', 'produtos.nome_produto', 'produtos.cor_produto')
                ->orderBy('itens.id_item')
                ->get()
                ->groupBy('id_venda');
        }

        return view('site.pedidos.pedidos', compact('pedidos', 'itensPorPedido'));
    }
}
