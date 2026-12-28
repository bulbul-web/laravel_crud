<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    if(Auth::check()){
        return redirect()->route("admin.dashboard");
    }
    return view('login');
});

Route::get('regi', [AuthController::class, 'regi'])->name('regi');
Route::get('user', [AuthController::class, 'user'])->name('user.data');

Route::post('regi', [AuthController::class, 'store'])->name('regi.store');
Route::post('login', [AuthController::class, 'login'])->name('login');

Route::get('dashboard', [AuthController::class, 'dashboard'])->name('admin.dashboard');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');