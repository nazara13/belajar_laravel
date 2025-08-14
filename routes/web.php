<?php

use Illuminate\Support\Facades\Route;
use Filament\Facades\Filament;
use App\Http\Controllers\Auth\LoginController;
use App\Models\User;

Route::get('/email/verify', function () {
    return view('auth.verify');
})->middleware('auth')->name('verification.notice');

// Jika verifikasi berhasil
Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = User::findOrFail($id);

    if (! hash_equals($hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Invalid verification link');
    }

    $user->markEmailAsVerified();

    return redirect('/home');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::get('/email/resend', function () {
    auth()->user()->sendEmailVerificationNotification();

    return back()->with('resent', true);
})->middleware('auth')->name('verification.resend');



Route::get('/', function () {
    return view('welcome');
});


#Route::get('/admin/login', [Filament::class, 'login'])->name('filament.auth.login');
#Route::post('/admin/login', [Filament::class, 'handleLogin'])->name('filament.auth.handleLogin');
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.submit');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');




