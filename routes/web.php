<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\FaskesController;
use App\Http\Controllers\TreatmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Screening
    Route::resource('screenings', ScreeningController::class);
    
    // Medication
    Route::resource('medications', MedicationController::class);
    Route::post('/medications/{medication}/log', [MedicationController::class, 'logMedication'])->name('medications.log');
    
    // Consultation
    Route::resource('consultations', ConsultationController::class);
    Route::post('/consultations/{consultation}/message', [ConsultationController::class, 'sendMessage'])->name('consultations.message');
    
    // Treatment
    Route::resource('treatments', TreatmentController::class);
    Route::post('/treatments/{treatment}/progress', [TreatmentController::class, 'updateProgress'])->name('treatments.progress');
});

// Public routes
Route::get('/education', [EducationController::class, 'index'])->name('education.index');
Route::get('/education/{educationContent}', [EducationController::class, 'show'])->name('education.show');

Route::get('/faskes', [FaskesController::class, 'index'])->name('faskes.index');
Route::get('/faskes/{faskes}', [FaskesController::class, 'show'])->name('faskes.show');

require __DIR__.'/auth.php';
