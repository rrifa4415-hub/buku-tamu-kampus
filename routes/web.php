<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');

Route::resource('events', EventController::class)->except(['show']);

Route::get('buku-tamu', [GuestController::class, 'index'])->name('guests.index');
Route::get('buku-tamu/{event}', [GuestController::class, 'create'])->name('guests.create');
Route::post('buku-tamu/{event}', [GuestController::class, 'store'])->name('guests.store');
