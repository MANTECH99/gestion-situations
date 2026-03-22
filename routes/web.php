<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SituationController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SituationController::class, 'dashboard'])->name('dashboard');
    Route::get('/situations', [SituationController::class, 'index'])->name('situations.index');
    Route::post('/situations', [SituationController::class, 'store'])->name('situations.store');
    Route::post('/situations/update-deposit', [SituationController::class, 'updateDeposit'])->name('situations.update-deposit');
    Route::delete('/situations/{situation}', [SituationController::class, 'destroy'])->name('situations.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/situations/{situation}/edit', [SituationController::class, 'edit'])->name('situations.edit');
    Route::put('/situations/{situation}', [SituationController::class, 'update'])->name('situations.update');
    Route::get('/export/{month}/{year}', [SituationController::class, 'exportPdf'])->name('situations.export');
    // routes/web.php
// Ajouter cette route

    Route::get('/situations/history/{month}/{year}', [SituationController::class, 'getHistory'])->name('situations.history');
    Route::post('/situations/reset-deposit', [SituationController::class, 'resetDeposit'])->name('situations.reset-deposit');
});
