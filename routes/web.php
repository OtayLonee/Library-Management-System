<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AccountController;

// 1. PUBLIC ROUTES
Route::middleware(['guest'])->group(function () {
    Route::get('/', function () { return view('auth.role-selection'); })->name('login');
    Route::get('/login/student', [AuthController::class, 'showStudentLogin'])->name('login.student');
    Route::get('/login/staff', [AuthController::class, 'showStaffLogin'])->name('login.staff');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// 2. SHARED AUTH ROUTES
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// 3. STUDENT ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'index'])->name('home');
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::get('/library', [BookController::class, 'index'])->name('library.index');

    // Add these:
    Route::post('/library/request/{bookId}', [StudentController::class, 'requestBook'])->name('student.request');
    Route::patch('/dashboard/return/{id}', [StudentController::class, 'returnBook'])->name('student.return');
    Route::delete('/library/cancel/{id}', [StudentController::class, 'cancelRequest'])->name('student.cancel');
});

// 4. STAFF & ADMIN ROUTES (Restricted)
// Ensure your 'role' middleware supports ['staff', 'admin']
Route::middleware(['auth', 'role:staff,admin'])->group(function () {
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
    Route::get('/staff/requests', [StaffController::class, 'requests'])->name('staff.requests');
    Route::post('/staff/approve/{id}', [StaffController::class, 'approve'])->name('staff.approve');
    Route::post('/staff/return/{id}', [StaffController::class, 'confirmReturn'])->name('staff.return');

    Route::get('/borrowed', [StaffController::class, 'viewBorrowed'])->name('staff.borrowed');
    // CRUD operations for books are now protected
    Route::resource('books', BookController::class);
});

// 5. ADMIN ONLY ROUTES (Strict)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/user/{id}', [AdminController::class, 'showUser'])->name('admin.user.show');
    Route::get('/admin/staff/create', [AdminController::class, 'showCreateStaffForm'])->name('admin.staff.create');
    Route::post('/admin/staff/store', [AdminController::class, 'storeStaff'])->name('admin.staff.store');
});
