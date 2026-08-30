<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\PartialSignupController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('landing');

Auth::routes(['verify' => true]);

Route::post('/partial-signups', [PartialSignupController::class, 'store'])->name('partial-signups.store');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'user.active', 'verified'])->group(function (): void {
    Route::get('/dashboard', [AccountController::class, 'show'])->name('dashboard');
    Route::post('/account/deactivate', [AccountController::class, 'deactivate'])->name('account.deactivate');
});
