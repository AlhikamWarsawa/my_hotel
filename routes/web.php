<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'home'])->name('home');
Route::get('/produk', [BookingController::class, 'produk'])->name('produk');
Route::get('/harga', [BookingController::class, 'harga'])->name('harga');
Route::get('/tentang', [BookingController::class, 'tentang'])->name('tentang');

Route::get('/pesan', [BookingController::class, 'create'])->name('pesan');
Route::post('/pesan', [BookingController::class, 'store'])->name('booking.store');

Route::get('/hasil', [BookingController::class, 'index'])->name('hasil');
Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
