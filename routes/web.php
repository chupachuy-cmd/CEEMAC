<?php

use App\Http\Controllers\AcademicHistoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentRequirementController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolPeriodController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('perfil/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::get('students', [StudentController::class, 'index'])->name('students.index');
    Route::get('students/create', [StudentController::class, 'create'])
        ->middleware('role:admin')->name('students.create');
    Route::post('students', [StudentController::class, 'store'])
        ->middleware('role:admin')->name('students.store');
    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('students/{student}/edit', [StudentController::class, 'edit'])
        ->middleware('role:admin')->name('students.edit');
    Route::put('students/{student}', [StudentController::class, 'update'])
        ->middleware('role:admin')->name('students.update');
    Route::delete('students/{student}', [StudentController::class, 'destroy'])
        ->middleware('role:admin')->name('students.destroy');

    Route::post('students/{student}/documents', [DocumentController::class, 'store'])
        ->name('documents.store');
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
    Route::get('documents/{document}/view', [DocumentController::class, 'view'])
        ->name('documents.view');
    Route::patch('documents/{document}/validate', [DocumentController::class, 'actualizarEstatus'])
        ->middleware('role:admin')->name('documents.validate');
    Route::delete('documents/{document}', [DocumentController::class, 'destroy'])
        ->middleware('role:admin')->name('documents.destroy');

    Route::get('courses/{course}/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::post('courses/{course}/grades', [GradeController::class, 'store'])->name('grades.store');
    Route::post('courses/{course}/enrollments', [EnrollmentController::class, 'store'])
        ->name('enrollments.store');
    Route::delete('courses/{course}/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->name('enrollments.destroy');

    Route::get('historial', [AcademicHistoryController::class, 'index'])->name('history.index');
    Route::get('historial/{student:matricula}', [AcademicHistoryController::class, 'show'])
        ->name('history.show');
    Route::get('historial/{student:matricula}/pdf', [AcademicHistoryController::class, 'pdf'])
        ->name('history.pdf');

    Route::middleware('role:admin')->group(function () {
        Route::resource('periods', SchoolPeriodController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('subjects', SubjectController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('groups', GroupController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('courses', CourseController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('document-requirements', DocumentRequirementController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
    });
});
