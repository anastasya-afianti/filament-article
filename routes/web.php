<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/news', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/news/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
