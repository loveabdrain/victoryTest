<?php

use Illuminate\Support\Facades\Route;
use Src\Controllers\AuthController;
use Src\Controllers\CommentController;
use Src\Controllers\PostController;

Route::prefix('v1/')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('user.login');
    Route::post('register', [AuthController::class, 'register'])->name('user.register');

    Route::prefix('posts')->group(function () {
        Route::get('/', [PostController::class, 'getList'])->name('post.getList');
        Route::get('/{post}', [PostController::class, 'getById'])->name('post.getById');
    });

    Route::prefix('comments')->group(function () {
        Route::get('/{post}', [CommentController::class, 'getList'])->name('comments.getList');
    });

    Route::group(['middleware' => ['auth', 'api']], function () {
        Route::get('me', [AuthController::class, 'me'])->name('user.me');

        Route::prefix('posts')->group(function () {
            Route::post('/', [PostController::class, 'create'])->name('post.create');
            Route::patch('/{post}', [PostController::class, 'update'])->name('post.update');
            Route::delete('/{post}', [PostController::class, 'delete'])->name('post.delete');
        });

        Route::prefix('comments')->group(function () {
            Route::post('/vote/{comment}', [CommentController::class, 'vote'])->name('comments.vote');
            Route::post('/{post}', [CommentController::class, 'create'])->name('comments.create');
            Route::delete('/{comment}', [CommentController::class, 'delete'])->name('comments.delete');

        });

    });
});
