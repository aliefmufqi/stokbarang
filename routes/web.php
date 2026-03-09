<?php

use App\Http\Controllers\BarangController;

Route::resource('barang', BarangController::class);
Route::get('/', [BarangController::class, 'index']);

