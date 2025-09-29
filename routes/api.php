<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aqui é onde você registra suas rotas de API. Elas são carregadas pelo
| RouteServiceProvider dentro do grupo "api".
|
*/

// Rota de cadastro
Route::post('/register', [AuthController::class, 'register']);

// Rota de login
Route::post('/login', [AuthController::class, 'login']);

// Rotas protegidas (precisam de token)
Route::middleware('auth:sanctum')->group(function () {
    // Perfil do usuário logado
    Route::get('/profile', [AuthController::class, 'profile']);
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
