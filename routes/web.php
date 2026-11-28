<?php

use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;


Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/sapa', [SapaController::class, 'index']);

Route::get('/about', function () {
    return view ('pages.about', [
        'Nama' => 'Tengku',
        'Nim' => '707082400138',
        'Prodi' => 'Design Creative Multimedia',
        'Kelas' => 'D4SM-48-05'
    ]);
});
Route::view('/contact', 'pages.contact');
Route::get('/product', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/addProduct', [ProductController::class, 'addProduct'])->name('products.add');
Route::post('/product', [ProductController::class, 'storeProduct'])->name('products.store');
Route::get('/product/{id}', [ProductController::class, 'showProduct'])->name('products.show');
Route::get('/product/{id}/edit', [ProductController::class, 'editProduct'])->name('products.edit');
Route::put('/product/{id}', [ProductController::class, 'updateProduct'])->name('products.update');
Route::delete('/product/{id}', [ProductController::class, 'destroyProduct'])->name('products.destroy');
Route::resource('/category', CategoryController::class);