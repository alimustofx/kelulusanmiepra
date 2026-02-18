<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StudentController; 
use App\Http\Controllers\Public\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('public.welcome');

Route::get('/cek-kelulusan', [SearchController::class, 'index'])->name('public.search');
Route::post('/check', [SearchController::class, 'check'])->name('public.check');


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    
    // Manajemen Siswa
    Route::prefix('admin')->name('admin.')->group(function() {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        
        // Pengaturan Timer
        Route::post('/settings', [StudentController::class, 'updateSettings'])->name('settings.update');
        // Tambahkan ini supaya kalau di-refresh tidak error 405
        Route::get('/settings', function() { return redirect()->route('dashboard'); });
    });

    // Profile Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';