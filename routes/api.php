<?php

use App\Http\Controllers\UsersController;
use App\Http\Controllers\AppointmentsController;
use App\Models\Appointments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//this is the endpoint with prefix /api
Route::post('/login', [UsersController::class, 'login']);
Route::post('/register', [UsersController::class, 'register']);

//modify this
//this group mean return user's data if authenticated successfully
Route::middleware('auth:sanctum')->group(function(){
    Route::get('/user', [UsersController::class, 'index']);
    // Route::post('/book', [Appointments::class ,'store']);
    Route::post('/book', [AppointmentsController::class, 'store']);
});


