<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/home', function () {
    return view('home');
});

Route::get('/about/{name}', function ($name) {
    echo "hello $name";
    return view('about', ['name' => $name]);
});


Route::get("/product", [ProductController::class, 'index'])->name('product.index');
Route::get("/product/create", [ProductController::class, 'create'])->name('product.create');
Route::post("/product/create", [ProductController::class, 'store'])->name('product.store');


Route::redirect('/home', '/');