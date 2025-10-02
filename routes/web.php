<?php

use App\Http\Controllers\GuestController;

Route::get('/', [GuestController::class, 'dashboard'])->name('dashboard');

Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
Route::get('/guests/create', [GuestController::class, 'create'])->name('guests.create');
Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
Route::get('/guests/{guest}/edit', [GuestController::class, 'edit'])->name('guests.edit');
Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');


