<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AdminVacunas;
use App\Http\Controllers\AdminCitas;
use App\Http\Controllers\AdminVeterinary;
use App\Http\Controllers\AdminOwner;
use App\Http\Controllers\AdminTratamientos;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\AdminPet;

Route::middleware(['auth:web,veterinary'])->prefix('admin')->group(function () {

    Route::get('estadisticas', [StatisticsController::class, 'statistics'])->name('admin.statistics');

    Route::get('estadisticas/species', [StatisticsController::class, 'species'])->name('admin.statistics.species');
});


Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('', [Admin::class, 'index'])->name('admin');

    Route::get('acount', [Admin::class, 'acount'])->name('acount');



    //-- Vacunas --//
    Route::get('vacuna', [AdminVacunas::class, 'vacuna'])->name('vacuna');

    Route::post('vacuna', [AdminVacunas::class, 'storeVacuna'])->name('storeVacuna');

    Route::get('vacuna/{vacuna}/edit', [AdminVacunas::class, 'editVacuna'])->name('editVacuna');

    Route::delete('vacuna/{vacuna}/delete', [AdminVacunas::class, 'destroyVacuna'])->name('destroyVacuna');

    Route::put('vacuna/{vacuna}/update', [AdminVacunas::class, 'updateVacuna'])->name('updateVacuna');

    Route::get('vacuna/exportarExcel', [AdminVacunas::class, 'exportarExcelVacunas'])->name('exportarExcelVacunas');

    Route::get('vacuna/exportarPdf', [AdminVacunas::class, 'exportarPdfVacunas'])->name('exportarPdfVacunas');


    //-- Tratamientos --//
    Route::get('tratamientos', [AdminTratamientos::class, 'index'])->name('admin.tratamientos');

    Route::get('tratamientos/{id}/more', [AdminTratamientos::class, 'more'])->name('admin.tratamientos.more');

    Route::get('tratamientos/crear', [AdminTratamientos::class, 'create'])->name('admin.tratamientos.create');

    Route::post('tratamientos/store', [AdminTratamientos::class, 'store'])->name('admin.tratamientos.store');

    Route::get('tratamientos/{id}/edit', [AdminTratamientos::class, 'edit'])->name('admin.tratamientos.edit');

    Route::put('tratamientos/{id}/update', [AdminTratamientos::class, 'update'])->name('admin.tratamientos.update');

    Route::delete('tratamientos/{id}/delete', [AdminTratamientos::class, 'destroy'])->name('admin.tratamientos.destroy');


    //-- Usuarios --//
    Route::get('user', [Admin::class, 'user'])->name('user');


    //-- Owner --//
    Route::get('user/{owner}/editowner', [AdminOwner::class, 'editOwner'])->name('user.editOwner');

    Route::put('user/{owner}/updateowner', [AdminOwner::class, 'updateOwner'])->name('updateOwner');

    Route::post('user/createowner', [AdminOwner::class, 'createOwner'])->name('createOwner');

    Route::delete('user/{owner}/deleteowner', [AdminOwner::class, 'deleteOwner'])->name('deleteOwner');

    Route::get('user/{owner}/ownermore', [AdminOwner::class, 'ownerMore'])->name('user.ownerMore');

    //-- Pets --//
    Route::get('pet/{id}/more', [AdminPet::class, 'more'])->name('user.petMore');

    Route::get('pet/{id}/edit', [AdminPet::class, 'edit'])->name('user.petEdit');

    Route::put('pet/{id}/update', [AdminPet::class, 'update'])->name('user.petUpdate');


    //-- Veterinary --//
    Route::get('user/{veterinary}/editveterinary', [AdminVeterinary::class, 'editVeterinary'])->name('user.editVeterinary');

    Route::get('user/{veterinary}/veterinarymore', [AdminVeterinary::class, 'moreVeterinary'])->name('user.veterinaryMore');

    Route::put('user/{veterinary}/updateveterinary', [AdminVeterinary::class, 'updateVeterinary'])->name('updateVeterinary');

    Route::post('user/createveterinary', [AdminVeterinary::class, 'createVeterinary'])->name('createVeterinary');

    Route::delete('user/{veterinary}/deleteveterinary', [AdminVeterinary::class, 'deleteVeterinary'])->name('deleteVeterinary');

    Route::get('user/exportarExcel', [AdminVeterinary::class, 'exportarExcelVeterinary'])->name('exportarExcelVeterinary');

    Route::get('user/exportarPdf', [AdminVeterinary::class, 'exportarPdfVeterinary'])->name('exportarPdfVeterinary');

    //-- Citas --//

    Route::get('citas/{cita}/citasmore', [AdminCitas::class, 'citaMore'])->name('citas.citasmore');

    Route::get('/citas', [AdminCitas::class, 'citas'])->name('citas');

    Route::get('/error', [Admin::class, 'error'])->name('error');



    Route::get('/adminconfig', [Admin::class, 'adminconfig'])->name('adminconfig');

    Route::get('/citas/{cita}/edit', [AdminCitas::class, 'editCita'])->name('citas.editCita');

    Route::delete('/citas/{cita}/delete', [AdminCitas::class, 'destroyCita'])->name('destroyCita');

    Route::put('/citas/{cita}/update', [AdminCitas::class, 'updateCita'])->name('updateCita');

    //-- Configuración y errores --//

    Route::get('error', [Admin::class, 'error'])->name('error');

    Route::get('adminconfig', [Admin::class, 'adminconfig'])->name('adminconfig');
});
