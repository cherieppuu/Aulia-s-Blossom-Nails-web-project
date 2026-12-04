<?php

use App\Http\Controllers\admin\dashboardController;
use App\Http\Controllers\admin\bookingsController;
use App\Http\Controllers\admin\galeriController;
use App\Http\Controllers\admin\pengelolaanController;
use App\Http\Controllers\admin\profilController;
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

// client page
Route::get('/', [homeController::class, 'index']);
Route::get('/gallery', [galleryController::class, 'index']);
Route::get('/pricelist', [pricelistController::class, 'index']);
Route::get('/booking', [bookingController::class, 'index']);
Route::get('/location', [locationController::class, 'index']);

// admin page

Route::get('/admin/dashboard', [dashboardController::class, 'index']);
Route::get('/admin/booking', [bookingsController::class, 'index']);
Route::get('/admin/pengelolaan', [pengelolaanController::class, 'index']);
Route::get('/admin/profil', [profilController::class, 'index']);
Route::get('/admin/galeri', [galeriController::class, 'index']);


Route::get('/login', function () {
    return view('admin.login');
});
