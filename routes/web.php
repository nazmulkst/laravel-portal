<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';


Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function(){
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin');
    Route::group(['prefix' => 'user'], function(){
        Route::get('index', [\App\Http\Controllers\UserController::class, 'index']);
        Route::get('create', [\App\Http\Controllers\UserController::class, 'create']);
        Route::post('store', [\App\Http\Controllers\UserController::class, 'store']);
        Route::post('update', [\App\Http\Controllers\UserController::class, 'update'])->middleware('admin');
        Route::get('delete/{id}', [\App\Http\Controllers\UserController::class, 'delete'])->middleware('admin');
        Route::get('edit/{id}', [\App\Http\Controllers\UserController::class, 'edit'])->middleware('admin');
        // Dealer Middleware
        Route::post('update', [\App\Http\Controllers\UserController::class, 'update'])->middleware('dealer');
        Route::get('delete/{id}', [\App\Http\Controllers\UserController::class, 'delete'])->middleware('dealer');
        Route::get('edit/{id}', [\App\Http\Controllers\UserController::class, 'edit'])->middleware('dealer');
        // User Profile
        // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('profile', [\App\Http\Controllers\UserController::class, 'profile'])->name('profile.edit');
        Route::post('profile-update', [\App\Http\Controllers\UserController::class, 'profileUpdate']);
        Route::post('fileupload', [\App\Http\Controllers\UserController::class, 'fileupload']);
    });
    Route::group(['prefix' => 'config'], function(){
        // Admin Configuration
        Route::get('index', [\App\Http\Controllers\ConfigController::class, 'index'])->middleware('admin');
        Route::get('edit', [\App\Http\Controllers\ConfigController::class, 'edit'])->middleware('admin');
        Route::post('store', [\App\Http\Controllers\ConfigController::class, 'update'])->middleware('admin');
    });
});
