<?php

use Illuminate\Support\Facades\Route;

// Importar rutas organizadas
require __DIR__.'/admin/admin.php';
require __DIR__.'/owner/owner.php';
require __DIR__.'/veterinary/veterinary.php';
require __DIR__.'/general/general.php';







// use App\Http\Controllers\Admin;
// use App\Http\Controllers\ownerController;
// use App\Http\Controllers\GeneralController;

// Route::get('/admin/acount', [Admin::class, 'acount'])->name('acount');

// Route::get('/admin/estadisticas', [Admin::class, 'estadisticas'])->name('estadisticas');

// //-- Ruta Admin Vacunas --//

// Route::get('/admin', [Admin::class, 'index'])->name('admin');

// Route::get('/admin/vacuna', [Admin::class, 'vacuna'])->name('vacuna');

// Route::post('/admin/vacuna', [Admin::class, 'storeVacuna'])->name('storeVacuna');

// Route::get('/admin/vacuna/{vacuna}/edit', [Admin::class, 'editVacuna'])->name('editVacuna');

// Route::delete('/admin/vacuna/{vacuna}/delete', [Admin::class, 'destroyVacuna'])->name('destroyVacuna');

// Route::put('/admin/vacuna/{vacuna}/update', [Admin::class, 'updateVacuna'])->name('updateVacuna');

// //-- Ruta Admin Citas --//

// Route::get('/admin/citas', [Admin::class, 'citas'])->name('citas');

// Route::get('/admin/citas/{cita}/edit', [Admin::class, 'editCita'])->name('editCita');

// Route::delete('/admin/citas/{cita}/delete', [Admin::class, 'destroyCita'])->name('destroyCita');

// Route::put('/admin/citas/{cita}/update', [Admin::class, 'updateCita'])->name('updateCita');

// //-- Ruta Admin Usuarios --//

// Route::get('/admin/user', [Admin::class, 'user'])->name('user');

// //- Ruta Admin Owner -//

// Route::get('/admin/user/{owner}/editowner', [Admin::class, 'editOwner'])->name('editOwner');

// Route::put('/admin/user/{owner}/updateowner', [Admin::class, 'updateOwner'])->name('updateOwner');

// Route::post('/admin/user/createowner', [Admin::class, 'createOwner'])->name('createOwner');

// Route::delete('/admin/user/{owner}/deleteowner', [Admin::class, 'deleteOwner'])->name('deleteOwner');

// //- Ruta Admin Veterinary -//

// Route::get('/admin/user/{veterinary}/editveterinary', [Admin::class, 'editVeterinary'])->name('editVeterinary');

// Route::put('/admin/user/{veterinary}/updateveterinary', [Admin::class, 'updateVeterinary'])->name('updateVeterinary');

// Route::post('/admin/user/createveterinary', [Admin::class, 'createVeterinary'])->name('createVeterinary');

// Route::delete('/admin/user/{veterinary}/deleteveterinary', [Admin::class, 'deleteVeterinary'])->name('deleteVeterinary');

// //- Rutas Owner Citas -//

// Route::get('/owner', [ownerController::class, 'index'])->name('owner');

// Route::get('/owner/acount', [ownerController::class, 'acountOwner'])->name('acountOwner');

// Route::get('/owner/citas', [ownerController::class, 'citasOwner'])->name('citasOwner');

// Route::post('/owner/citas', [ownerController::class, 'storeCitaOwner'])->name('storeCitaOwner');

// //- Rutas Owner Mascotas -//

// Route::get('/owner/pet', [ownerController::class, 'ownerPet'])->name('owner.pet');

// Route::get('/owner/createPet', [ownerController::class, 'createPet'])->name('createPet');

// Route::post('/owner/pet', [ownerController::class, 'storePet'])->name('storePet');

// Route::get('/owner/pet/{pet}/edit', [ownerController::class, 'editPet'])->name('editPet');

// Route::put('/owner/pet/{pet}/update', [ownerController::class, 'updatePet'])->name('updatePet');

// Route::delete('/owner/pet/{pet}/delete', [ownerController::class, 'deletePet'])->name('deletePet');

// //- Rutas generales -//

// Route::get('/', [GeneralController::class, 'home'])->name('home');

// Route::get('/login', [GeneralController::class, 'login'])->name('login');

// Route::get('/logout', [GeneralController::class, 'logout'])->name('logout');

// Route::get('/admin/adminconfig', [Admin::class, 'adminconfig'])->name('adminconfig');

// Route::get('/admin/error', [Admin::class, 'error'])->name('error');

// Route::get('/register', [GeneralController::class, 'register'])->name('register');

// Route::get('/route.test', [GeneralController::class, 'routeTest'])->name('route.test');


// Route::get('/create', [GeneralController::class, 'create'])->name('create');
