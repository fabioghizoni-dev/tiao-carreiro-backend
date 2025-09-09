<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MusicController;
use App\Http\Controllers\Api\SuggestionController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rotas públicas
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Rotas públicas de músicas
Route::get('musics', [MusicController::class, 'index']);
Route::get('musics/{music}', [MusicController::class, 'show']);

// Rotas públicas de sugestões
Route::post('suggestions', [SuggestionController::class, 'store']);

// Rotas protegidas por autenticação
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('revoke-all', [AuthController::class, 'revokeAll']);
    });

    // Expenses
    Route::apiResource('expenses', ExpenseController::class);

    // Rotas administrativas
    Route::prefix('admin')->middleware('is_admin')->group(function () {
        // Gerenciamento de músicas
        Route::post('musics', [MusicController::class, 'store']);
        Route::put('musics/{music}', [MusicController::class, 'update']);
        Route::delete('musics/{music}', [MusicController::class, 'destroy']);

        // Gerenciamento de sugestões
        Route::get('suggestions', [SuggestionController::class, 'index']);
        Route::get('suggestions/{suggestion}', [SuggestionController::class, 'show']);
        Route::put('suggestions/{suggestion}/approve', [SuggestionController::class, 'approve']);
        Route::put('suggestions/{suggestion}/reject', [SuggestionController::class, 'reject']);
        Route::delete('suggestions/{suggestion}', [SuggestionController::class, 'destroy']);
    });
});

// Rota de fallback para API
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint não encontrado'
    ], 404);
});
