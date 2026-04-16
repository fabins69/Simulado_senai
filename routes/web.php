<?php

use App\Livewire\Auth\Login;

use App\Livewire\Produtos\ProdutosCreate;
use App\Livewire\Produtos\ProdutosIndex;
use Illuminate\Support\Facades\Route;

Route::get('/produtos', ProdutosCreate::class)->name('produtos.create');
Route::get('/produtos/index', ProdutosIndex::class)->name('produtos.index');
Route::get('/login', Login::class)->name('login');