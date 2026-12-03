<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Veřejná část
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/akce/{event}', [CatalogController::class, 'show'])->name('catalog.show');
Route::post('/akce/{event}/registrace', [RegistrationController::class, 'store'])->name('registrations.store');

// Správa akcí (CRUD)
Route::resource('events', EventController::class);
