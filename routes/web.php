<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SportFieldController;
use App\Http\Controllers\UserController;

// ================= HALAMAN PENGUNJUNG =================

Route::get('/', function () {
    $sportFields = \App\Models\SportField::latest()->take(3)->get();
    $totalLapangan = \App\Models\SportField::count();

    return view('page.home', compact('sportFields', 'totalLapangan'));
})->name('home');

Route::get('/profil', function () {
    return view('page.profil');
})->name('profil');

Route::get('/data', [SportFieldController::class, 'index'])
    ->name('data');

// ================= GAMBAR LAPANGAN =================

Route::get('/field-image/{filename}', function ($filename) {
    $filename = basename($filename);
    $path = 'sport-fields/' . $filename;

    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return Storage::disk('public')->response($path);
})->where('filename', '[A-Za-z0-9._-]+')
  ->name('field.image');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/contact', function () {
    return view('page.contact');
})->name('contact');

// ================= LOGIN =================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// ================= HALAMAN ADMIN =================

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        $totalLapangan = \App\Models\SportField::count();
        $totalUser = \App\Models\User::count();
        $totalAdmin = \App\Models\User::where('role', 'admin')->count();

        return view('admin.dashboard', compact(
            'totalLapangan',
            'totalUser',
            'totalAdmin'
        ));
    })->name('dashboard');

    Route::get('/sport-fields', [SportFieldController::class, 'adminIndex'])
        ->name('sport-fields.index');

    Route::get('/sport-fields/export-pdf', [SportFieldController::class, 'exportPdf'])
        ->name('sport-fields.export-pdf');

    Route::resource('sport-fields', SportFieldController::class)
        ->except(['index', 'show']);

    Route::resource('users', UserController::class)
        ->except(['show']);

    Route::get('/sport-fields/{id}/export-pdf',
        [SportFieldController::class, 'exportPdfSingle']
    )->name('sport-fields.export-pdf.single');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});