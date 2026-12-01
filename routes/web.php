<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Public routes — anyone can access
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes — only logged-in users
Route::middleware(['auth', 'log.request'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    // Post CRUD routes
    Route::get('/posts', [PostController::class, 'index']);          // list all
    Route::post('/posts', [PostController::class, 'store']);         // create
    Route::get('/posts/{id}', [PostController::class, 'show']);      // show one
    Route::put('/posts/{id}', [PostController::class, 'update']);    // update (owner OR admin)
    Route::delete('/posts/{id}', [PostController::class, 'destroy']); // delete (owner OR admin)

    Route::prefix('admin') 
        ->name('admin.')
        ->middleware('admin.route')
        ->group(function () {
            Route::put('/posts/{id}', [AdminController::class, 'updatePost'])->name('posts.update');
            Route::delete('/posts/{id}', [AdminController::class, 'deleteUserPost'])->name('posts.destroy');
            Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.destroy');
        });
});
