<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('/post')->group(function () {
    Route::Post('/get', [PostController::class, 'getPosts']);
    Route::post('/add', [PostController::class, 'addPost']);
    Route::post('/{id}/edit', [PostController::class, 'editPost'])->whereNumber('id');
    Route::post('/{id}/delete', [PostController::class, 'deletePost'])->whereNumber('id');
    Route::post('/{id}/restore', [PostController::class, 'restorePost'])->whereNumber('id');
    Route::post('/{id}/force_delete', [PostController::class, 'forceDeletePost'])->whereNumber('id');
    Route::post('/{id}/get', [PostController::class, 'getPost'])->whereNumber('id');
});
