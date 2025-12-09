<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\PlaylistController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Suas rotas da API de Música
Route::apiResource('musicas', MusicaController::class);
Route::apiResource('playlists', PlaylistController::class);

// Rotas para gerenciar músicas nas playlists
Route::post('playlists/{playlist}/musicas', [PlaylistController::class, 'addMusica']);
Route::delete('playlists/{playlist}/musicas/{musica}', [PlaylistController::class, 'removeMusica']);