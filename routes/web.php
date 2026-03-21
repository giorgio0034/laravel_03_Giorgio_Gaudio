<?php

use Illuminate\Support\Facades\Route;

use \App\Http\Controllers\BlogController;
use \App\Http\Controllers\MagicController;

Route::get('/', [BlogController::class, 'home'])->name('blog.home');



Route::get('/Pagina-indice', [MagicController::class, 'index'])->name('blog.index');
Route::get('/casata/{nome}', [MagicController::class, 'show'])->name('casata.show');
