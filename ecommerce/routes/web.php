<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    if (Auth::check()) return redirect('/products');
    return view('login');
})->name('login');

Route::post('/auth', [SiteController::class, 'auth'])->name('auth');

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});

Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    
    // Nested routes for variants
    Route::get('products/{product}/variants', [VariantController::class, 'index'])->name('variants.index');
    Route::get('products/{product}/variants/create', [VariantController::class, 'create'])->name('variants.create');
    Route::post('products/{product}/variants', [VariantController::class, 'store'])->name('variants.store');
    Route::get('products/{product}/variants/{variant}/edit', [VariantController::class, 'edit'])->name('variants.edit');
    Route::put('products/{product}/variants/{variant}', [VariantController::class, 'update'])->name('variants.update');
    Route::delete('products/{product}/variants/{variant}', [VariantController::class, 'destroy'])->name('variants.destroy');
});
