<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExampleController;
use Illuminate\Http\Request;

// SAMO RUTE, BEZ KLASA!
Route::get('/profile/edit', [ProfileController::class, 'showForm']);
Route::post('/profile/result', [ProfileController::class, 'processForm']);

Route::get('/example/create', [ExampleController::class, 'create']);
Route::post('/example/result-controller', [ExampleController::class, 'store']);
