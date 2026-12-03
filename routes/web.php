```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN PUBLIK
// ==========================================

Route::get('/', function () {
    return view('home');
})->name('home');

// Daftar kursus
Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

// Cek kuota kursus
Route::get('/courses/{id}/availability', function ($id) {
    $course = Course::withCount('enrollments')->find($id);

    if (!$course) {
        return response()->json([
            'message' => 'Kursus tidak ditemukan.'
        ], 404);
    }

    if ($course->status !== 'open') {
        return response()->json([
            'course' => $course->name,
            'remaining' => 0,
            'message' => 'Kursus tidak tersedia atau sudah ditutup.'
        ]);
    }

    $remaining = max(
        0,
        (int) $course->quota - $course->enrollments_count
    );

    return response()->json([
        'course' => $course->name,
        'remaining' => $remaining,
        'message' => $remaining > 0
            ? 'Kursi masih tersedia.'
            : 'Maaf, kursus sudah penuh.'
    ]);
})->name('courses.availability');

// Detail kursus publik
Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->whereNumber('course')
    ->name('courses.show');


// ==========================================
// PENDAFTARAN PESERTA PUBLIK
// ==========================================

Route::get('/participants/create', [ParticipantController::class, 'create'])
    ->name('participants.create');

Route::post('/participants', [ParticipantController::class, 'store'])
    ->name('participants.store');


// ==========================================
// LOGIN DAN RESET PASSWORD
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


// ==========================================
// ADMIN DAN OPERATOR
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    // Profil
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // --------------------------------------
    // PENGELOLAAN KURSUS
    // --------------------------------------

    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->whereNumber('course')
        ->name('courses.edit');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->whereNumber('course')
        ->name('courses.update');


    // --------------------------------------
    // PENGELOLAAN PESERTA
    // --------------------------------------

    Route::get('/participants', [ParticipantController::class, 'index'])
        ->name('participants.index');


    // --------------------------------------
    // PENGELOLAAN ENROLLMENT
    // --------------------------------------

    Route::get('/enrollments', [EnrollmentController::class, 'index'])
        ->name('enrollments.index');

    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])
        ->name('enrollments.create');

    Route::post('/enrollments', [EnrollmentController::class, 'store'])
        ->name('enrollments.store');
});


// ==========================================
// KHUSUS ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // --------------------------------------
    // LAPORAN KURSUS DAN PENDAFTARAN
    // --------------------------------------

    Route::get('/reports/courses', [ReportController::class, 'courses'])
        ->name('reports.courses');

    Route::get('/reports/registrations', [ReportController::class, 'registrations'])
        ->name('reports.registrations');


    // --------------------------------------
    // HAPUS KURSUS DAN PESERTA
    // --------------------------------------

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->whereNumber('course')
        ->name('courses.destroy');

    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->whereNumber('participant')
        ->name('participants.destroy');


    // --------------------------------------
    // KELOLA AKUN ADMIN DAN OPERATOR
    // --------------------------------------

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->whereNumber('user')
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');
});
