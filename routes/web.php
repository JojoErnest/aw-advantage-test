<?php

// use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Actions\Login;
use App\Actions\Register;
use App\Actions\Logout;
use App\Actions\Profile\EditProfile;
use App\Actions\Profile\UpdateProfile;
use App\Actions\Profile\DeleteProfile;
use App\Actions\ShowLogin;
use App\Actions\ShowRegister;
use App\Actions\ShowForgotPassword;
use App\Actions\ForgotPassword;
use App\Actions\ShowResetPassword;
use App\Actions\ResetPassword;
use App\Actions\SendEmailVerif;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// Route::post('/login', Login::class)->name('login');
// Route::post('/register', Register::class)
//     ->middleware('guest')
//     ->name('register');
// Route::post('/logout', Logout::class)->name('logout')
//     ->middleware('auth')
//     ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', EditProfile::class)->name('profile.edit');
    Route::patch('/profile', UpdateProfile::class)->name('profile.update');
    Route::delete('/profile', DeleteProfile::class)->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', ShowLogin::class)->name('login');
    Route::post('/login', Login::class);

    Route::get('/register', ShowRegister::class)->name('register');
    Route::post('/register', Register::class);
});

Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('forgot-password', ShowForgotPassword::class)
        ->name('password.request');
    Route::post('forgot-password', ForgotPassword::class)
        ->name('password.email');

    Route::get('reset-password/{token}', ShowResetPassword::class)
        ->name('password.reset');
    Route::put('reset-password', ResetPassword::class)
        ->name('password.update');
});

Route::post('email/verification-notification', SendEmailVerif::class)
    ->middleware(['auth','throttle:6,1'])
    ->name('verification.send');


// require __DIR__.'/auth.php';
