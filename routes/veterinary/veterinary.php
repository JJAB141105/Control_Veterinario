<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VeterinaryController;
use App\Http\Controllers\AdminCitas;
use App\Http\Controllers\Admin;

Route::get('/home', [VeterinaryController::class, 'index'])->name('veterinary.home');
Route::get('/citas', [VeterinaryController::class, 'citas'])->name('veterinary.citas');

Route::middleware(['auth:web,veterinary'])->prefix('/veterinary')->group(function () {
    Route::get('/citas', [AdminCitas::class, 'citas'])->name('citas');

    Route::get('/error', [Admin::class, 'error'])->name('error');

    Route::get('/estadisticas', [Admin::class, 'estadisticas'])->name('estadisticas');

    Route::get('/adminconfig', [Admin::class, 'adminconfig'])->name('adminconfig');

    Route::get('/citas/{cita}/edit', [AdminCitas::class, 'editCita'])->name('citas.editCita');

    Route::delete('/citas/{cita}/delete', [AdminCitas::class, 'destroyCita'])->name('destroyCita');

    Route::put('/citas/{cita}/update', [AdminCitas::class, 'updateCita'])->name('updateCita');
});
