<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('regi', [AuthController::class, 'regi'])->name('regi');
Route::post('regi', [AuthController::class, 'store'])->name('regi.store');