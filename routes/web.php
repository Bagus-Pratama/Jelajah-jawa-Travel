<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PackageController;

Route::get('/', [DashboardController::class, 'direct'])->name('direct');
Route::get('/home', [DashboardController::class, 'homeUser'])->name('home.user');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login/store', [LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function() {
    Route::get('/home/admin', [DashboardController::class, 'homeAdmin'])->name('home.admin');

    #Destinasi
    
    Route::get('/home/admin/destination', [DestinationController::class, 'index'])->name('destination.index');
    Route::get('/home/admin/destination/create', [DestinationController::class, 'create'])->name('destination.create');
    Route::post('/home/admin/destination/store', [DestinationController::class, 'store'])->name('destination.store');
    Route::get('/home/admin/destination/edit/{id}', [DestinationController::class, 'edit'])->name('destination.edit');
    Route::put('/home/admin/destination/update/{id}', [DestinationController::class, 'update'])->name('destination.update');
    Route::delete   ('/home/admin/destination/delete/{id}', [DestinationController::class, 'destroy'])->name('destination.destroy');

    #Packages
    Route::resource('package', PackageController::class)->except(['show']);
});