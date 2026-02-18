<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ownerController;
use App\Http\Controllers\OwnerControllerCitas;
use App\Http\Controllers\OwnerControllerPets;

Route::get('/register', [ownerController::class, 'showRegister'])->name('owner.register');
Route::post('/register', [ownerController::class, 'store'])->name('owner.store');
Route::get('/citas/{cita}/download', [OwnerControllerCitas::class, 'downloadCitaPdf'])->name('downloadCitaPdf');
Route::get('/tratamientos/{tratamiento}/download', [OwnerControllerCitas::class, 'downloadTratamientoPdf'])->name('downloadTratamientoPdf');


Route::middleware(['auth:owner'])->prefix('/owner')->group(function () {

    Route::get('', [ownerController::class, 'index'])->name('owner');
    Route::get('/acount', [ownerController::class, 'acountOwner'])->name('acountOwner');
    Route::delete('/delete/{id}', [ownerController::class, 'destroy'])->name('destroyOwner');
    Route::get('/edit/{id}', [ownerController::class, 'edit'])->name('editOwner');
    Route::put('/update/{id}', [ownerController::class, 'update'])->name('updateOwnerOwner');


    // -- citas -- //
    Route::get('/citas', [OwnerControllerCitas::class, 'citasOwner'])->name('citasOwner');

    Route::get('/citas/{cita}/more', [OwnerControllerCitas::class, 'CitaMoreOwner'])->name('CitaMoreOwner');

    Route::post('/citas', [OwnerControllerCitas::class, 'storeCitaOwner'])->name('storeCitaOwner');

    Route::get('/citas/{cita}/edit', [OwnerControllerCitas::class, 'editCitaOwner'])->name('editCitaOwner');

    Route::put('/citas/{cita}/update', [OwnerControllerCitas::class, 'updateCitaOwner'])->name('updateCitaOwner');

    Route::delete('/citas/{cita}/delete', [OwnerControllerCitas::class, 'destroyCitaOwner'])->name('destroyCitaOwner');

    Route::get('/citas/{cita}/download', [OwnerControllerCitas::class, 'downloadCitaPdf'])->name('downloadCitaPdf');


    // -- mascotas -- //
    Route::get('/owner/pet', [OwnerControllerPets::class, 'ownerPet'])->name('owner.pet');

    Route::get('/owner/pet/{pet}/more', [OwnerControllerPets::class, 'petMore'])->name('petMore');

    Route::get('/owner/createPet', [OwnerControllerPets::class, 'createPet'])->name('createPet');

    Route::post('/owner/pet', [OwnerControllerPets::class, 'storePet'])->name('storePet');

    Route::get('/owner/pet/{pet}/edit', [OwnerControllerPets::class, 'editPet'])->name('editPet');

    Route::put('/owner/pet/{pet}/update', [OwnerControllerPets::class, 'updatePet'])->name('updatePet');

    Route::delete('/owner/pet/{pet}/delete', [OwnerControllerPets::class, 'deletePet'])->name('deletePet');
});
