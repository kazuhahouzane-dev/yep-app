<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ThreadController;

// ----------------- Home page -----------------
Route::get('/', [BoardController::class, 'home'])->name('home');

// ----------------- Auth pages -----------------
require __DIR__.'/auth.php';

// ----------------- Board pages -----------------
Route::get('/boards/{slug}', [BoardController::class, 'show'])->name('boards.show');
Route::post('/boards/{slug}/posts', [PostController::class, 'store'])->name('posts.store');

// ----------------- Thread pages -----------------
Route::get('/thread/{thread}', [ThreadController::class, 'show'])->name('threads.show');
Route::post('/thread/{thread}/reply', [PostController::class, 'reply'])->name('posts.reply');
Route::delete('/thread/{thread}', [ThreadController::class, 'destroy'])->name('threads.destroy');

// ----------------- Delete posts -----------------
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.delete');

// ----------------- Cleanup (optional) -----------------
Route::get('/cleanup-posts', function () {
    $deleted = \App\Models\Post::where('last_reply_at', '<', now()->subHour())->delete();
    return "Deleted $deleted old post(s)";
});

// ----------------- Dashboard redirect -----------------
Route::get('/dashboard', function () { return redirect('/'); })->name('dashboard');