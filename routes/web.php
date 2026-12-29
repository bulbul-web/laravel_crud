<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;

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


Route::get('category', [CategoryController::class, 'categoryList'])->name('category.list')->middleware("auth");
Route::post('/category/store', [CategoryController::class, 'storeCategory'])->name('category.store')->middleware("auth");
Route::post('/category/update', [CategoryController::class, 'updateCategory'])->name('category.update')->middleware("auth");
Route::delete('/category/delete/{id}', [CategoryController::class, 'deleteCategory'])->name('category.delete')->middleware("auth");