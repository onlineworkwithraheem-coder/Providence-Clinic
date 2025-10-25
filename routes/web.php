<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScientificApparatusController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\EducationalActivityController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Auth::routes();

// Public Routes
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/scientific-apparatus', [ScientificApparatusController::class, 'publicIndex'])->name('scientific.apparatus');
Route::get('/medicines', [MedicineController::class, 'publicIndex'])->name('medicines');
Route::get('/education', [EducationalActivityController::class, 'publicIndex'])->name('education');

// Client Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::post('/feedback', [HomeController::class, 'storeFeedback'])->name('feedback.store');
    // Add more client routes here
});

// Admin Routes (Protected)
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('scientific-apparatus', ScientificApparatusController::class)->parameters([
        'scientific-apparatus' => 'scientificApparatus'
    ]);
    Route::resource('medicines', MedicineController::class);
    Route::resource('educational-activities', EducationalActivityController::class);
});