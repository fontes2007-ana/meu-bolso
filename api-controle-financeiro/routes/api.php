<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LancamentoController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn (\Illuminate\Http\Request $r) => $r->user());

    Route::apiResource('categorias', CategoriaController::class);

    // O resumo precisa vir antes do apiResource para não ser confundido com {lancamento}.
    Route::get('lancamentos/resumo', [LancamentoController::class, 'resumo']);
    Route::apiResource('lancamentos', LancamentoController::class);
});
