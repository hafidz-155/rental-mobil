<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;

// Auth Routes
Auth::routes();

// Public Routes
Route::get('/', function () {
    // Featured cars for home
    $featuredCars = \App\Models\Car::where('status', 'available')->take(3)->get();
    return view('welcome', compact('featuredCars'));
})->name('home');

Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car:slug}', [CarController::class, 'show'])->name('cars.show');

// Customer Routes (Auth Required)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'index'])->name('dashboard');
    Route::get('/bookings/create/{car:slug}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings/{car:slug}', [BookingController::class, 'store'])->name('bookings.store');
    Route::put('/bookings/{booking}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
    
    // Reviews
    Route::post('/cars/{car:slug}/reviews', [CarController::class, 'storeReview'])->name('cars.reviews.store');
});

// Superadmin Routes
Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});

// Admin Routes (Role Required)
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Brand Management
    Route::get('/brands', [AdminController::class, 'brands'])->name('brands.index');
    Route::get('/brands/create', [AdminController::class, 'createBrand'])->name('brands.create');
    Route::post('/brands', [AdminController::class, 'storeBrand'])->name('brands.store');
    Route::get('/brands/{brand}/edit', [AdminController::class, 'editBrand'])->name('brands.edit');
    Route::put('/brands/{brand}', [AdminController::class, 'updateBrand'])->name('brands.update');
    Route::delete('/brands/{brand}', [AdminController::class, 'destroyBrand'])->name('brands.destroy');

    // User Management (Superadmin only logic handled in separate group)

    // Maintenance Management
    Route::get('/maintenances', [AdminController::class, 'maintenances'])->name('maintenances.index');
    Route::get('/maintenances/create', [AdminController::class, 'createMaintenance'])->name('maintenances.create');
    Route::post('/maintenances', [AdminController::class, 'storeMaintenance'])->name('maintenances.store');
    Route::get('/maintenances/{maintenance}/edit', [AdminController::class, 'editMaintenance'])->name('maintenances.edit');
    Route::put('/maintenances/{maintenance}', [AdminController::class, 'updateMaintenance'])->name('maintenances.update');
    Route::delete('/maintenances/{maintenance}', [AdminController::class, 'destroyMaintenance'])->name('maintenances.destroy');

    // Car Management
    Route::get('/cars', [AdminController::class, 'cars'])->name('cars.index');
    Route::get('/cars/create', [AdminController::class, 'createCar'])->name('cars.create');
    Route::post('/cars', [AdminController::class, 'storeCar'])->name('cars.store');
    Route::get('/cars/{car}/edit', [AdminController::class, 'editCar'])->name('cars.edit');
    Route::put('/cars/{car}', [AdminController::class, 'updateCar'])->name('cars.update');
    Route::delete('/cars/{car}', [AdminController::class, 'destroyCar'])->name('cars.destroy');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
    Route::get('/reports/export', [AdminController::class, 'exportReport'])->name('reports.export');

    // Bookings Management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings.index');
    Route::put('/bookings/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('bookings.status.update');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
