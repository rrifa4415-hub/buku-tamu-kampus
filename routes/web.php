<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\RecapController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');

Route::resource('events', EventController::class)->except(['show']);

Route::get('buku-tamu', [GuestController::class, 'index'])->name('guests.index');
Route::get('buku-tamu/{event}', [GuestController::class, 'create'])->name('guests.create');
Route::post('buku-tamu/{event}', [GuestController::class, 'store'])->name('guests.store');

Route::get('rekap', [RecapController::class, 'index'])->name('rekap.index');
Route::get('events/{event}/rekap', [RecapController::class, 'show'])->name('rekap.show');
Route::get('events/{event}/rekap/export', [RecapController::class, 'export'])->name('rekap.export');
