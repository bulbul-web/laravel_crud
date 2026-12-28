<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    if(Auth::check()){
        return redirect()->route("user.data");
    }
    return view('login');
});

Route::get('regi', [AuthController::class, 'regi'])->name('regi');
Route::get('user', [AuthController::class, 'user'])->name('user.data');

Route::post('regi', [AuthController::class, 'store'])->name('regi.store');
Route::post('login', [AuthController::class, 'login'])->name('login');
