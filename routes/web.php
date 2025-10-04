<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ManpowerController;
use App\Http\Controllers\Admin\ServiceController;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::post('/send-email', [FrontController::class, 'send'])->name('send.email');
Route::post('/inquiry', [ManpowerController::class, 'store'])->name('manpower.store');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
     Route::get('/dashboard',[AdminController::class,'index'])->name('dashboard');

    Route::get('/service/list',[ServiceController::class,'index'])->name('service.list');
    Route::get('/service/create',[ServiceController::class,'create'])->name('service.create');
    Route::post('/service',[ServiceController::class,'store'])->name('service.store');
    Route::get('/service/edit/{id}',[ServiceController::class,'edit'])->name('service.edit');
    Route::put('/service/{id}',[ServiceController::class,'update'])->name('service.update');
    Route::patch('/service/{id}', [ServiceController::class, 'updateStatus'])->name('service.updateStatus');

    Route::get('/manpower/list',[ManpowerController::class,'index'])->name('manpower.list');
});
