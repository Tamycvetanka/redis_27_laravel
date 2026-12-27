<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/profile/image', [ProfileController::class, 'changeAvatar'])
        ->name('profile.image');
});

Route::resource('shipments', ShipmentController::class)
    ->only(['index', 'create', 'store', 'show']);

require __DIR__ . '/auth.php';
