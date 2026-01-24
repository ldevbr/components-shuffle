<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rota para listar todas as páginas
Route::get('/pages', [PageController::class, 'index'])->name('pages.index');

// Rota para exibir uma página específica
Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show');
