<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RelationController;
use App\Http\Controllers\ExampleHelperController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\RekamMedisController;

Route::get('/', function () {
    return view('dashboard');
});

// Blank Page Route
Route::get('/blank-page', function () {
    return view('blank-page');
});

Route::get('/relations', [RelationController::class, 'index']);
Route::get('/helperexample', [ExampleHelperController::class, 'index']);
Route::get('/hewan', [HewanController::class, 'index']); 
Route::get('/rekammedis', [RekamMedisController::class, 'riwayatRekamMedis']);