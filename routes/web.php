<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return redirect('/produk');
});

Route::get('/tentang', [PageController::class, 'tentang']);
Route::get('/produk', [PageController::class, 'produk']);
Route::get('/kontak', [PageController::class, 'kontak']);

Route::get('/produk/create', [ProdukController::class, 'create']);
Route::post('/produk', [ProdukController::class, 'store']);
Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit']);
Route::put('/produk/{produk}', [ProdukController::class, 'update']);
Route::delete('/produk/{produk}', [ProdukController::class, 'destroy']);