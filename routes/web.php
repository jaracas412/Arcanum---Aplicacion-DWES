<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CasaController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\HechizoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('home'); // Dashboard
    })->name('home');

    Route::get('/perfil', [UserController::class, 'profile'])->name('users.profile');

    // Admin Routes (Assuming simple check or middleware later, for now just auth)
    // We can add a middleware or check in controller.

    Route::resource('casas', CasaController::class);
    Route::resource('clases', ClaseController::class);
    Route::resource('hechizos', HechizoController::class);
    Route::resource('inscripciones', InscripcionController::class);
    Route::resource('users', UserController::class);
});
