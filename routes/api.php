<?php

use App\Http\Controllers\Api\AdminLoginController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\UserLoginController;
use App\Http\Controllers\Api\WriterLoginController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

//Route::post('login', UserLoginController::class.'@login');
Route::post('/user/login', UserLoginController::class);
Route::post('/admin/login', AdminLoginController::class);
Route::post('/writer/login', WriterLoginController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('posts', PostController::class);
Route::apiResource('tags', TagController::class);
