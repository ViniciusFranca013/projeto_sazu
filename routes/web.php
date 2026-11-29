<?php

use App\Http\Controllers\CidadaoController;
use App\Http\Controllers\OcorrenciaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [CidadaoController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/ocorrencias/{ocorrencia}/imagem', [OcorrenciaController::class, 'imagem'])
        ->name('ocorrencias.imagem');

    Route::get('/ocorrencias/{ocorrencia}/edit-admin', [OcorrenciaController::class, 'editAdmin'])
        ->name('ocorrencias.edit_admin');
});

Route::resource('posts', PostController::class);
Route::resource('cidadaos', CidadaoController::class);
Route::resource('ocorrencias', OcorrenciaController::class);

require __DIR__.'/auth.php';