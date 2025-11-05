<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ✅ Arahkan root "/" langsung ke halaman utama karyawan (setelah login)
Route::get('/', function () {
    return redirect()->route('employees.index');
});

// ✅ Dashboard Laravel Breeze diarahkan ke halaman karyawan juga
Route::get('/dashboard', function () {
    return redirect()->route('employees.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// ✅ Semua route di bawah ini hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // 🔹 Profil User (default dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🔹 CRUD Department
    Route::resource('departments', DepartmentController::class);

    // 🔹 CRUD Employee + fitur Export
    Route::resource('employees', EmployeeController::class);
    Route::get('employees/export', [EmployeeController::class, 'export'])->name('employees.export');
});

// ✅ Route Auth (Login, Register, Forgot Password)
require __DIR__ . '/auth.php';
