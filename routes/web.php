<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [ArticleController::class, 'index']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/detail/{id}', [ArticleController::class, 'detail'])->name('articles.detail');;



Route::get('/articles/detail', function () {
    return 'Article Detail';
});

Route::get('/articles/more', function () {
    $id = 2;
    return redirect("/articles/detail/$id");
});

// Route::get('/articles/more', function () {
//     return redirect()->route('articles.detail', ['id' => 2]);
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
