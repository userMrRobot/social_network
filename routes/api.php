<?php

use App\Http\Controllers\PostImageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('post.index');
    Route::get('/posts', [PostController::class, 'index'])->name('post.index');
    //показ постов у подписчика
    Route::get('/users/{user}/posts', [UserController::class, 'post'])->name('user.post');
    Route::get('/users/{user}/toggle_followings', [UserController::class, 'toggleFollowing'])->name('user.toggleFollowing');
    // показ постов в Новостях
    Route::get('/users/followings', [UserController::class, 'followings'])->name('user.following');
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::post('/posts', [PostController::class, 'store'])->name('post.store');
    Route::get('/posts/{post}/toggle_liked', [PostController::class, 'toggle_liked'])->name('post.toggle_liked');
    Route::post('/posts/{post}/reposted', [PostController::class, 'reposted'])->name('post.reposted');
    Route::post('/posts/{post}/comment', [PostController::class, 'comment'])->name('post.comment');
    Route::get('/posts/{post}/comment_show', [PostController::class, 'commentShow'])->name('post.commentShow');


    Route::post('/post_images', [PostImageController::class, 'store'])->name('post_image.store');
});
