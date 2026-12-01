<?php

use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    $featuredProperties = \App\Models\Property::with('user')
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('featuredProperties'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [
    DashboardController::class,
    'index'
])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// Property browsing for authenticated users
Route::middleware('auth')->group(function () {

    Route::get('/properties', [PropertyController::class, 'index'])
        ->name('properties.index');

    Route::get('/my-listings', [PropertyController::class, 'myListings'])
        ->name('properties.mine');

    Route::get('/properties/create', [PropertyController::class, 'create'])
        ->name('properties.create');

    Route::post('/properties', [PropertyController::class, 'store'])
        ->name('properties.store');

    Route::get('/properties/{property}', [PropertyController::class, 'show'])
        ->name('properties.show');

    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])
        ->name('properties.edit');

    Route::put('/properties/{property}', [PropertyController::class, 'update'])
        ->name('properties.update');

    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])
        ->name('properties.destroy');

    
Route::delete(
    '/properties/{property}/images/{image}',
    [PropertyController::class, 'destroyImage']
)->name('properties.images.destroy');


Route::patch(
    '/properties/{property}/images/{image}/primary',
    [PropertyController::class, 'setPrimaryImage']
)->name('properties.images.primary');

});


Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [
        WishlistController::class, 'index'
    ])->name('wishlist.index');

    Route::post('/wishlist/{property}', [
        WishlistController::class, 'store'
    ])->name('wishlist.store');

    Route::delete('/wishlist/{property}', [
        WishlistController::class, 'destroy'
    ])->name('wishlist.destroy');
});




