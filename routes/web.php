<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $posts = Post::all();
    return view('posts.index', compact('posts'));
});

Route::resource('/comment', CommentController::class);

Route::post('/search', [PostController::class, 'search'])->name('post.search');
Route::post('/admsearch', [AdminController::class, 'search'])->name('admin.search');

Route::resource('/feedback', FeedbackController::class);
Route::get('feedback/result', [FeedbackController::class, 'result'])->name('feedback.result');

Route::get('/admin', function () {
    $posts = Post::all();
    return view('admin', compact('posts'));
})->name('admin');

Route::resource('/posts', PostController::class);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
