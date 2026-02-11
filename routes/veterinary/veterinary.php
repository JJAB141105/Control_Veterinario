<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VeterinaryController;
use App\Http\Controllers\AdminCitas;
use App\Http\Controllers\Admin;

Route::get('/home', [VeterinaryController::class, 'index'])->name('veterinary.home');
Route::get('/citas', [VeterinaryController::class, 'citas'])->name('veterinary.citas');

Route::middleware(['auth:web,veterinary'])->prefix('/veterinary')->group(function () {});
