<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('/post')->name('post.')->group(function () {
    Route::get('/add', [PostController::class, 'addIndex'])->name('add');
    Route::post('/add', [PostController::class, 'addPost'])->name('add.submit');
    Route::get('/{id}/edit', [PostController::class, 'editIndex'])->whereNumber('id')->name('edit');
    Route::post('/{id}/edit', [PostController::class, 'editPost'])->whereNumber('id')->name('edit.submit');
    Route::get('/{id}/delete', [PostController::class, 'deletePost'])->whereNumber('id')->name('delete');
    Route::get('/{id}/restore', [PostController::class, 'restorePost'])->whereNumber('id')->name('restore');
    Route::get('/{id}/force_delete', [PostController::class, 'forceDeletePost'])->whereNumber('id')->name('force_delete');
});
