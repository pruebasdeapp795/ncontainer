<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\InspectorLoginController;
use App\Http\Controllers\Auth\PersonalLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/login/admin', [AdminLoginController::class, 'showLoginForm'])->name('login.admin');
Route::post('/login/admin', [AdminLoginController::class, 'login']);
Route::post('/logout/admin', [AdminLoginController::class, 'logout'])->name('logout.admin');

Route::get('/login/inspector', [InspectorLoginController::class, 'showLoginForm'])->name('login.inspector');
Route::post('/login/inspector', [InspectorLoginController::class, 'login']);
Route::post('/logout/inspector', [InspectorLoginController::class, 'logout'])->name('logout.inspector');

Route::get('/login/personal', [PersonalLoginController::class, 'showLoginForm'])->name('login.personal');
Route::post('/login/personal', [PersonalLoginController::class, 'login']);
Route::post('/logout/personal', [PersonalLoginController::class, 'logout'])->name('logout.personal');

Route::middleware(['role:admin,admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['role:inspector,inspector'])->group(function () {
    Route::get('/inspector/dashboard', function () {
        return view('inspector.dashboard');
    })->name('inspector.dashboard');
});

Route::middleware(['role:personal,personal'])->group(function () {
    Route::get('/personal/dashboard', function () {
        return view('personal.dashboard');
    })->name('personal.dashboard');
});

Route::get('/',function (){
    return view('inicio.index');
});