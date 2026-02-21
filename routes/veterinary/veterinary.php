<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VeterinaryController;
use App\Http\Controllers\AdminCitas;
use App\Http\Controllers\Admin;

Route::middleware(['auth:web,veterinary'])->prefix('/veterinary')->group(function () {

    Route::get('/home', [VeterinaryController::class, 'index'])->name('veterinary.home');

    Route::get('/error', [VeterinaryController::class, 'error'])->name('veterinary.error');

    Route::get('/citas', [VeterinaryController::class, 'citas'])->name('veterinary.citas');

    Route::get('/tratamientos', [VeterinaryController::class, 'tratamientos'])->name('veterinary.tratamientos');

    Route::get('/vacunas-disponibles', [VeterinaryController::class, 'vacunas'])->name('veterinary.vacunas');

    Route::get('/atender-cita/{cita}', [VeterinaryController::class, 'atenderCita'])->name('veterinary.atender');

    Route::post('/guardar-tratamiento', [VeterinaryController::class, 'guardarTratamiento'])->name('veterinary.guardarTratamiento');

    Route::get('/tratamientos/{id}/edit', [VeterinaryController::class, 'editTratamiento'])->name('veterinary.tratamientos.edit');

    Route::get('/tratamientos/{id}/more', [VeterinaryController::class, 'showTratamiento'])->name('veterinary.tratamientos.more');

    Route::put('/tratamientos/{id}/update', [VeterinaryController::class, 'updateTratamiento'])->name('veterinary.tratamientos.update');

    Route::get('/veterinary/configuracion', [VeterinaryController::class, 'config'])->name('veterinary.config');

    Route::put('/veterinary/configuracion/update', [VeterinaryController::class, 'updateConfig'])->name('veterinary.update');
});

Route::middleware(['auth:web,veterinary'])->group(function () {

    Route::get('/citas', [AdminCitas::class, 'citas'])->name('citas');

    Route::get('/estadisticas', [Admin::class, 'estadisticas'])->name('estadisticas');

    Route::get('/adminconfig', [Admin::class, 'adminconfig'])->name('adminconfig');

    Route::get('/citas/{cita}/edit', [AdminCitas::class, 'editCita'])->name('citas.editCita');

    Route::delete('/citas/{cita}/delete', [AdminCitas::class, 'destroyCita'])->name('destroyCita');

    Route::put('/citas/{cita}/update', [AdminCitas::class, 'updateCita'])->name('updateCita');
});
