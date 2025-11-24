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
Route::middleware('auth:api_admin')->group(function () {
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('tags', TagController::class);
});
Route::middleware('auth:api_writer')->group(function () {
    Route::apiResource('posts', PostController::class)->except(['index']);
});
Route::middleware('auth:api_users')->middleware('auth:api_writer')->group(function () {
    Route::apiResource('posts', PostController::class)->only(['index']);
});
