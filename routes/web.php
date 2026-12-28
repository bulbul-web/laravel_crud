<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    if(Auth::check()){
        return redirect()->route("admin.dashboard");
    } else {
        return view('login');
    }
})->name('login');

Route::get('regi', [AuthController::class, 'regi'])->name('regi');
Route::get('user', [AuthController::class, 'user'])->name('user.data')->middleware("auth");
Route::get('dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard')->middleware("auth");

Route::post('regi', [AuthController::class, 'store'])->name('regi.store');
Route::post('login', [AuthController::class, 'login'])->name('user.login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
