<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneralController;

Route::get('/', [GeneralController::class, 'home'])->name('home');

Route::get('/error', [GeneralController::class, 'general_error'])->name('general.error');

Route::get('/problem', [GeneralController::class, 'problem'])->name('problem');

Route::get('/login', [GeneralController::class, 'login'])->name('login');

Route::post('/login', [GeneralController::class, 'storeLogin'])->name('storeLogin');

Route::post('/logout', [GeneralController::class, 'logout'])->name('logout');

Route::get('/register', [GeneralController::class, 'register'])->name('register');

Route::get('/route.test', [GeneralController::class, 'routeTest'])->name('route.test');

Route::get('/create', [GeneralController::class, 'create'])->name('create');

Route::get('/welcome', [GeneralController::class, 'route'])->name('welcome');
