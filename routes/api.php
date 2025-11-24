<?php

use App\Http\Controllers\Api\AdminLoginController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UserLoginController;
use App\Http\Controllers\Api\WriterLoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::post('login', UserLoginController::class.'@login');
Route::post('/user/login', UserLoginController::class);
Route::post('/admin/login', AdminLoginController::class);
Route::post('/writer/login', WriterLoginController::class);
Route::apiResource('categories', CategoryController::class);
