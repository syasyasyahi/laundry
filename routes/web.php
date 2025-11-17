<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.login');
})->name('login');

Route::post('action-login', [\App\Http\Controllers\LoginController::class, 'actionLogin'])->name('login.action');
Route::get('logout', [\App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'administrator'])->group(function() {
    Route::get('dashboard-admin', function() {
        return view('admin.administrator.index');
    });
    Route::resource('users', UserController::class);
});

Route::middleware(['auth', 'operator'])->group(function() {
    Route::get('dashboard-operator', function() {
        return view('admin.operator.index');
    });
});
