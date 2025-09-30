<?php

use App\livewire\Home;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserMatchController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\UserController;
use App\Models\Major;



Route::view('/', 'welcome');

Route::get('/app',Home::class)->middleware('auth')->name('app');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile', function () {
        $faculties = \App\Models\Faculty::all();  // Ambil data fakultas
        $majors = \App\Models\Major::all();      // Ambil data jurusan
        return view('livewire.profile.profilelol', compact('faculties', 'majors'));
    })->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.delete');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Dynamic Faculty and Majors
Route::get('/get-majors/{facultyId}', function ($facultyId) {
    $majors = Major::where('faculty_id', $facultyId)->get();
    return response()->json(['majors' => $majors]);
});

// Menambahkan route untuk jurusan berdasarkan fakultas
Route::get('/majors-by-faculty/{facultyId}', function ($facultyId) {
    $faculty = \App\Models\Faculty::find($facultyId);

    if ($faculty) {
        $majors = $faculty->majors;  // Ambil jurusan terkait fakultas
        return response()->json([
            'majors' => $majors
        ]);
    }

    return response()->json(['majors' => []]);
});

// UserMatch Routes (Only authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/matches', [UserMatchController::class, 'index'])->name('matches.index');
    Route::get('/matches/{id}', [UserMatchController::class, 'show'])->name('matches.show');
    Route::post('/matches', [UserMatchController::class, 'store'])->name('matches.store');
    Route::delete('/matches/{id}', [UserMatchController::class, 'destroy'])->name('matches.destroy');
});

// Message Routes (Only authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');
});

// Create Account Route
Route::get('/create-account', function () {
    return view('livewire.pages.auth.create-account');
})->middleware('auth')->name('create.account');
// Route::get('/app', [UserController::class, 'showProfile'])->middleware('auth')->name('app');

require __DIR__.'/auth.php';
