<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyImportController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Login

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

//dashboard

Route::get('/dashboard', function () {
    return view('dashboard');
 })
    // ->middleware('auth')
     ->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])
    // ->middleware('auth')
    ->name('dashboard');

//logout

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

//STUDENT

Route::resource('students', StudentController::class);
    // ->middleware('auth');

//Course

Route::resource('courses', CourseController::class)
    ->middleware('auth');

//Fees
 
 Route::resource('fees', FeeController::class)
    ->middleware('auth');

//ATTENDANCE
// ATTENDANCE

Route::middleware('auth')->group(function () {

    // Export Excel
    Route::get(
        '/attendance/export',
        [AttendanceController::class, 'export']
    )->name('attendance.export');

    // Attendance CRUD
    Route::resource(
        'attendance',
        AttendanceController::class
    );
 
});

Route::get('/import-companies', [CompanyImportController::class, 'index']);
Route::post('/import-companies', [CompanyImportController::class, 'import'])
    ->name('companies.import');

Route::get('/companies', [CompanyController::class, 'index'])
    ->name('companies.index');

Route::get('/companies/suggestions', [CompanyController::class, 'suggestions'])
    ->name('companies.suggestions');