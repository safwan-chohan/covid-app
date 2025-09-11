<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\VaccineStockController;
use App\Http\Controllers\AdminController;

// ================= AUTH ROUTES ================= //
Route::get('/', [AuthController::class, 'chooseRole'])->name('choose.role');

Route::get('/login/{role}', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login/{role}', [AuthController::class, 'login'])->name('login');

Route::get('/register/{role}', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register/{role}', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= ADMIN DASHBOARD ================= //
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard')
    ->middleware('auth');

Route::post('/admin/hospital/approve/{id}', [AdminController::class, 'approveHospital'])
    ->name('admin.hospital.approve')
    ->middleware('auth');

// ================= PATIENT DASHBOARD ================= //
Route::get('/patient/dashboard', [PatientController::class, 'index'])
    ->name('patient.dashboard')
    ->middleware('auth');

// ================= HOSPITAL DASHBOARD ================= //
Route::get('/hospital/dashboard', [HospitalController::class, 'dashboard'])
    ->name('hospital.dashboard')
    ->middleware('auth');

// ================= OTHER ROUTES ================= //
// Hospital search, appointments, vaccine stock etc.
Route::get('/hospitals/search', [HospitalController::class, 'search'])->name('search.hospitals');
Route::get('/hospital/request/{id}', [HospitalController::class, 'request'])->name('hospital.request');
Route::post('/hospital/patient/{id}/vaccine', [HospitalController::class, 'addVaccine'])->name('hospital.addVaccine');
Route::get('/hospital/vaccine-stock', [VaccineStockController::class, 'index'])->name('hospital.vaccineStock');

// Static info page
Route::view('/info', 'info')->name('info.page');
Route::get('/hospital/eligible-patients', [HospitalController::class, 'eligiblePatients'])
    ->name('hospital.eligible.patients');
Route::post('/hospital/update-result/{id}', [HospitalController::class, 'updateResult'])
    ->name('hospital.update.result')
    ->middleware('auth');
Route::get('/patient/appointments', [PatientController::class, 'myAppointments'])
    ->name('patient.appointments')
    ->middleware('auth');

Route::get('/my-results', [PatientController::class, 'myResults'])
    ->name('patient.myResults')
    ->middleware('auth');
Route::post('/admin/hospital/approve/{id}', [AdminController::class, 'approveHospital'])
    ->name('hospital.approve')
    ->middleware('auth');

Route::post('/admin/hospital/reject/{id}', [AdminController::class, 'rejectHospital'])
    ->name('hospital.reject')
    ->middleware('auth');

    // ✅ Admin Hospital Approval Routes
Route::post('/admin/hospital/approve/{id}', [AdminController::class, 'approveHospital'])
    ->name('admin.hospital.approve')
    ->middleware('auth');

Route::post('/admin/hospital/reject/{id}', [AdminController::class, 'rejectHospital'])
    ->name('admin.hospital.reject')
    ->middleware('auth');
// Hospital approve/reject appointment
Route::post('/hospital/appointment/approve/{id}', [HospitalController::class, 'approve'])
    ->name('hospital.approve')
    ->middleware('auth');

Route::post('/hospital/appointment/reject/{id}', [HospitalController::class, 'reject'])
    ->name('hospital.reject')
    ->middleware('auth');