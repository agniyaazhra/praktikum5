<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatkulController;

Route::get('/matkul', [MatkulController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});
