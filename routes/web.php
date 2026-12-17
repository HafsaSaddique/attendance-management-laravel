<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Login / Logout
|--------------------------------------------------------------------------
*/
Route::middleware('guest:admin,teacher')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Administrator panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('classes', Admin\ClassController::class)
        ->except(['create', 'show'])->parameters(['classes' => 'schoolClass']);

    Route::resource('class-arms', Admin\ClassArmController::class)
        ->except(['create', 'show'])->parameters(['class-arms' => 'classArm']);

    Route::resource('teachers', Admin\TeacherController::class)->except(['create', 'show']);

    Route::resource('students', Admin\StudentController::class)->except(['create', 'show']);

    Route::resource('session-terms', Admin\SessionTermController::class)
        ->except(['create', 'show'])->parameters(['session-terms' => 'sessionTerm']);
    Route::patch('session-terms/{sessionTerm}/activate', [Admin\SessionTermController::class, 'activate'])
        ->name('session-terms.activate');

    // AJAX: class arms of a class (used by the "Class Arm" dropdowns)
    Route::get('classes/{schoolClass}/arms', [Admin\ClassArmController::class, 'forClass'])->name('classes.arms');
});

/*
|--------------------------------------------------------------------------
| Class teacher panel
|--------------------------------------------------------------------------
*/
Route::prefix('teacher')->name('teacher.')->middleware('auth:teacher')->group(function () {
    Route::get('/', [Teacher\DashboardController::class, 'index'])->name('dashboard');
    Route::get('students', [Teacher\StudentController::class, 'index'])->name('students.index');

    Route::get('attendance/take', [Teacher\AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('attendance/take', [Teacher\AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/class', [Teacher\AttendanceController::class, 'classReport'])->name('attendance.class');
    Route::get('attendance/student', [Teacher\AttendanceController::class, 'studentReport'])->name('attendance.student');
    Route::get('attendance/download', [Teacher\AttendanceController::class, 'download'])->name('attendance.download');
});
