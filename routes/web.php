<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DonatController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerServiceController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/profile', 'ProfileController@index')->name('profile');
Route::put('/profile', 'ProfileController@update')->name('profile.update');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::middleware('auth')->group(function () {
    Route::resource('user', UserController::class);
});


// ROUTE HALAMAN KATEGORI DAN YAP DONAT AJAH
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
Route::get('/donat', [DonatController::class, 'index'])->name('donat.index');

//ROUTE CUSTOMER BROOOOOOOOOOOOOOOOOOOOO 
Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
Route::post('/customer', [CustomerController::class, 'store'])->name('customer.store');
Route::get('/customer/{customer}/edit', [CustomerController::class, 'edit'])->name('customer.edit');
Route::put('/customer/{customer}', [CustomerController::class, 'update'])->name('customer.update');
Route::delete('/customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');

// ROUTE: KATEGORI MAS
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
Route::put('/category/{category}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');

// ROUTE BUAT DONAT MBAK
Route::get('/donat', [DonatController::class, 'index'])->name('donat.index');
Route::get('/donat/create', [DonatController::class, 'create'])->name('donat.create');
Route::post('/donat', [DonatController::class, 'store'])->name('donat.store');
Route::get('/donat/{donat}/edit', [DonatController::class, 'edit'])->name('donat.edit');
Route::put('/donat/{donat}', [DonatController::class, 'update'])->name('donat.update');
Route::delete('/donat/{donat}', [DonatController::class, 'destroy'])->name('donat.destroy');

//ROUTE BUAT TRANSAKSI YA ADEK ADEK KU
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{id}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');


//ROUTE BUAT CUSTOMER SERPIS  YA BROOO
Route::prefix('admin')->group(function () {
    Route::get('customer-service', [CustomerServiceController::class, 'index'])->name('customer-service.index');
    Route::get('customer-service/create', [CustomerServiceController::class, 'create'])->name('customer-service.create');
    Route::post('customer-service', [CustomerServiceController::class, 'store'])->name('customer-service.store');
    Route::delete('customer-service/{id}', [CustomerServiceController::class, 'destroy'])->name('customer-service.destroy');
});


Route::get('/img/{path}', function (Request $request, $path) {
    $safe = str_replace('..', '', $path);

    if (!Storage::disk('public')->exists($safe)) {
        abort(404);
    }

    $bytes = Storage::disk('public')->get($safe);
    $mime = Storage::disk('public')->mimeType($safe) ?? 'application/octet-stream';

    $configured = config('app.img_cors_origin', '*');
    $origin = app()->environment('local') ? '*' : $configured;

    return response($bytes, 200)
        ->header('Content-Type', $mime)
        ->header('Access-Control-Allow-Origin', $origin)
        ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
        ->header('Access-Control-Allow-Headers', '*')
        ->header('Cache-Control', 'public, max-age=86400');
})->where('path', '.*')->name('img');

Route::options(
    '/img/{any}',
    fn() =>
    response('', 204)
        ->header('Access-Control-Allow-Origin', app()->environment('local') ? '*' : config('app.img_cors_origin', '*'))
        ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
        ->header('Access-Control-Allow-Headers', '*')
)->where('any', '.*');