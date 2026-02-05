<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

// Rutas del reto
Route::get('/posts', [PostController::class, 'index']);      // Listar todos
Route::get('/posts/{id}', [PostController::class, 'show']);  // Ver uno
Route::post('/posts', [PostController::class, 'store']);     // Crear
Route::put('/posts/{id}', [PostController::class, 'edit']); // Actualizar (Edit)
Route::delete('/posts/{id}', [PostController::class, 'destroy']); // Borrar

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
