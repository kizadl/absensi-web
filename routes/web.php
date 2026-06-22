<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\PresensiExportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() && auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

// Legacy Breeze route name kept (referenced by navigation/verify-email); always
// lands the admin on the real admin dashboard instead of the old Breeze view.
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('mahasiswa/{mahasiswa}/reset-password', [MahasiswaController::class, 'resetPassword'])
        ->name('mahasiswa.reset-password');
    Route::resource('mahasiswa', MahasiswaController::class)
        ->except(['show']);

    Route::resource('courses', CourseController::class)
        ->except(['show']);

    // Presensi routes — literal export routes MUST precede the {attendance} wildcard.
    // Order: index → export/excel → export/pdf → {attendance} show (LAST).
    Route::get('presensi', [PresensiController::class, 'index'])->name('presensi.index');

    // Literal routes MUST come before the {attendance} wildcard below.
    Route::get('presensi/mahasiswa-search', [PresensiController::class, 'searchMahasiswa'])->name('presensi.mahasiswa-search');
    Route::get('presensi/export/excel', [PresensiExportController::class, 'excel'])->name('presensi.export.excel');
    Route::get('presensi/export/pdf', [PresensiExportController::class, 'pdf'])->name('presensi.export.pdf');

    // Parameterized show route comes LAST so it does not swallow /presensi/export/*.
    Route::get('presensi/{attendance}', [PresensiController::class, 'show'])->name('presensi.show');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
