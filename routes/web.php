<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocalServiceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LocalServiceController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('servicios', LocalServiceController::class)->except(['index']);
    Route::post('/servicios/{localService}/solicitar', [ServiceRequestController::class, 'store'])->name('requests.store');
    Route::get('/solicitudes', [ServiceRequestController::class, 'index'])->name('requests.index');
    Route::put('/solicitudes/{serviceRequest}', [ServiceRequestController::class, 'update'])->name('requests.update');
    Route::post('/solicitudes/{serviceRequest}/calificar', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/historial', [ServiceRequestController::class, 'history'])->name('history.index');

    Route::get('/admin', [AdminController::class, 'index'])->middleware('role:administrador')->name('admin.index');
});
