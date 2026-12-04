<?php

use App\Http\Controllers\bookingController;
use App\Http\Controllers\galleryController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\locationController;
use App\Http\Controllers\pricelistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [homeController::class, 'index']);
Route::get('/gallery', [galleryController::class, 'index']);
Route::get('/pricelist', [pricelistController::class, 'index']);
Route::get('/booking', [bookingController::class, 'index']);
Route::get('/location', [locationController::class, 'index']);
