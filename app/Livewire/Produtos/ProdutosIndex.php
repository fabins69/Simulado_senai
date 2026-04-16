<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutosIndex extends Component
{

    public function index(){

        Produto::all();

    }
    public function render()
    {
        return view('livewire.produtos.produtos-index');
    }
}
