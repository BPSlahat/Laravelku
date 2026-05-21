<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IzinController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/izin', [IzinController::class, 'index']);
Route::get('/izin/create', [IzinController::class, 'create']);
Route::post('/izin/store', [IzinController::class, 'store']);
Route::get('/izin/edit/{id}', [IzinController::class, 'edit']);
Route::post('/izin/update/{id}', [IzinController::class, 'update']);
Route::get('/izin/delete/{id}', [IzinController::class, 'destroy']);