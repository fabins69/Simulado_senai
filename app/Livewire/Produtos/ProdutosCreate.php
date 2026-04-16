<?php

namespace App\Livewire\Produtos;

use App\Models\Produto;
use Livewire\Component;

class ProdutosCreate extends Component
{
    public $nome;
    public $valor;
    public $tamanho;
    public $peso;
    public $materiais;
    public $estoque_min;

     

    public function store(){

        
        $this->validate([
            'nome' => 'required|max:255',
            'valor' => 'required',
            'tamanho' => 'required',
            'peso' => 'required',
            'materiais' => 'required',
            'estoque_min' => 'required'
        ]);

        Produto::create([
            'nome' => $this->nome,
            'valor' => $this->valor,
            'tamanho' => $this->tamanho,
            'peso' => $this->peso,
            'materiais' => $this->materiais,
            'estoque_min' => $this->estoque_min
        ]);

    return redirect()->to('produto.create');

    }


    public function render()
    {
        return view('livewire.produtos.produtos-create');
    }
}
