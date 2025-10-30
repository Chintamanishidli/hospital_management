<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PrescriptionController;

Route::get('/', function () {
    return view('home');
});

Route::get('/patients', fn() => redirect()->route('patients.index'));

Route::resource('/doctors', DoctorController::class);
Route::resource('/patients', PatientController::class);
Route::resource('/admissions', AdmissionController::class);

// Search endpoints
Route::get('/search', [SearchController::class, 'index'])->name('search.form');
Route::get('/search/patient', [SearchController::class, 'patientSearch'])->name('search.patient');


// Prescription routes
Route::get('/prescriptions/{admission}/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
Route::post('/prescriptions/{admission}', [PrescriptionController::class, 'store'])->name('prescriptions.store');
Route::get('/prescriptions/{id}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
Route::post('/prescriptions/{id}/add-medicine', [PrescriptionController::class, 'addMedicine'])->name('prescriptions.addMedicine');
