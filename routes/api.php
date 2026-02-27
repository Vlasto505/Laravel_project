<?php
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
//Route::get('/user', function (Request $request) {
//return $request->user();
//})->middleware('auth:sanctum');
Route::get('/hello', [TestController::class, 'testAction2']);
