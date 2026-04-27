<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = "tbl_categoria";
    protected $primaryKey = 'id_categoria';
    public $timestamps = true;
    
    const CREATE_AT = 'criado_em_categoria';
    const UPDATE_AT = 'atualizado_em_categoria';

    protected $fillable = [
        'nome_categoria',
        'descricao_categoria'
    ];
}
