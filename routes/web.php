<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Cookie\CookieJar;    
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [AuthController::class, 'loginpage'])->name('login');

Route::post('/loginfetch', [AuthController::class, 'fetchLogin'])->name('login.post');


// Product Routes
Route::get('/home', [HomePageController::class, 'show'])->name('homepage');

Route::get('/create', [ProductController::class, 'show'])->name('create.show');
Route::post('/insertingProduct', [ProductController::class, 'createProduct'])->name('create.insert');
Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
Route::post('/update/{id}', [ProductController::class, 'update'])->name('update.product');
Route::post('/delete/{id}', [ProductController::class, 'destroy'])->name('delete.product');

// Route::post('/fetchLogin', [AuthController::class, 'fetchLogin']);