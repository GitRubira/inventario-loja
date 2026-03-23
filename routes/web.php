<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdutoController;

Route::get('/', [ProdutoController::class, 'index']); // Tela inicial
Route::post('/produtos', [ProdutoController::class, 'store']); // Rota do formulário
Route::get('/popular', [ProdutoController::class, 'popular']); // Rota para popular o banco

// Rotas para Editar e Excluir
Route::get('/produtos/{id}/edit', [ProdutoController::class, 'edit']); // Tela de edição
Route::put('/produtos/{id}', [ProdutoController::class, 'update']); // Rota PUT
Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy']); // Rota DELETE
