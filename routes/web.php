<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChannelController;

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




Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/channels', [ChannelController::class, 'index'])->name('channels.index');

    Route::get('/channels/data', [ChannelController::class, 'data'])->name('channels.data');

    Route::post('/channels', [ChannelController::class, 'store'])->name('channels.store');

    Route::get('/channels/{id}', [ChannelController::class, 'show'])->name('channels.show');

    Route::put('/channels/{id}', [ChannelController::class, 'update'])->name('channels.update');

    Route::delete('/channels/{id}', [ChannelController::class, 'destroy'])
        ->name('channels.destroy');

    Route::post('/channels/{channelId}/servers', [ChannelController::class, 'storeServer'])
        ->name('channels.servers.store');

    Route::put('/servers/{id}', [ChannelController::class, 'updateServer'])
        ->name('servers.update');

    Route::delete('/servers/{id}', [ChannelController::class, 'destroyServer'])
        ->name('servers.destroy');
})->middleware("auth");
