<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;




Route::middleware('auth:api')->get('/user', [UserController::class, 'getUser']);
Route::apiResource('employees', EmployeeController::class);
Route::get('pdf', [EmployeeController::class,'exportPdf']);
Route::get('csv', [EmployeeController::class,'export']);

