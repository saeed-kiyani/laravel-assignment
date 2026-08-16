<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('index');
});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Register page
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Register form submission
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

// Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Store Collections
|--------------------------------------------------------------------------
*/

Route::get('/collections', [CollectionController::class, 'index'])
    ->middleware('auth')
    ->name('collections');

Route::get('/collections/create', [CollectionController::class, 'create'])
    ->middleware('auth')
    ->name('collections.create');

Route::post('/collections', [CollectionController::class, 'store'])
    ->middleware('auth')
    ->name('collections.store');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');