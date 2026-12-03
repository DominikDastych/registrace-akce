<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------
// Veřejná část – vidí jen publikované budoucí akce
// ---------------------------------------------------------------
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');            // katalog + filtr
Route::get('/akce/{event}', [CatalogController::class, 'show'])->name('catalog.show');  // detail akce
Route::post('/akce/{event}/registrace', [RegistrationController::class, 'store'])       // odeslání registrace
    ->name('registrations.store');

// ---------------------------------------------------------------
// Správa akcí (CRUD) – resource vytvoří 7 rout:
// events.index, create, store, show, edit, update, destroy
// (přehled: php artisan route:list)
// ---------------------------------------------------------------
Route::resource('events', EventController::class);
