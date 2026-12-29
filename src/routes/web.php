<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloWorldController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', [HelloWorldController::class,'index'])->name('hello');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/articles/{id}', [ArticleController::class, 'show'])
    ->whereNumber('id')
    ->name('articles.show');
    
Route::get('/hello', [HelloWorldController::class, 'index'])->name('hello');