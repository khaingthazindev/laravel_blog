<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [ArticleController::class, 'index']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/detail/{id}', [ArticleController::class, 'detail'])->name('articles.detail');
// Route::get('/articles/add', [ArticleController::class, 'add'])->middleware('auth');
Route::get('/articles/add', [ArticleController::class, 'add']);
Route::post('/articles/add', [ArticleController::class, 'create']);
Route::get('/articles/delete/{id}', [ArticleController::class, 'delete']);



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
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/articles');
});

Route::post('/comments/add', [CommentController::class, 'create']);
Route::get('/comments/delete/{id}', [CommentController::class, 'delete']);

Route::get('/home', function () {
    return redirect("/");
});
