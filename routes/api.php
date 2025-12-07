<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\SocialMediaLinkController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

/*
|--------------------------------------------------------------------------
| App Settings Routes
|--------------------------------------------------------------------------
*/
Route::get('/settings', [AppSettingController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/settings', [AppSettingController::class, 'storeOrUpdate']);
    Route::delete('/settings', [AppSettingController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Contact Messages Routes
|--------------------------------------------------------------------------
*/
Route::post('/contact-messages', [ContactMessageController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/contact-messages', [ContactMessageController::class, 'index']);
    Route::get('/contact-messages/{id}', [ContactMessageController::class, 'show']);
    Route::delete('/contact-messages/{id}', [ContactMessageController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Social Media Links Routes
|--------------------------------------------------------------------------
*/
Route::get('social-media-links', [SocialMediaLinkController::class, 'index']);
Route::get('social-media-links/{id}', [SocialMediaLinkController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('social-media-links', [SocialMediaLinkController::class, 'store']);
    Route::put('social-media-links/{id}', [SocialMediaLinkController::class, 'update']);
    Route::delete('social-media-links/{id}', [SocialMediaLinkController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Posts Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts', [PostController::class, 'index']);
    Route::post('/posts', [PostController::class, 'store']);
    Route::get('/posts/{id}', [PostController::class, 'show']);
    Route::post('/posts/{id}', [PostController::class, 'update']);
    Route::delete('/posts/{id}', [PostController::class, 'destroy']);
    Route::post('/posts/{id}/toggle-publish', [PostController::class, 'togglePublish']);
});

/*
|--------------------------------------------------------------------------
| About Us Routes
|--------------------------------------------------------------------------
*/
Route::get('/about-us', [AboutUsController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/about-us', [AboutUsController::class, 'storeOrUpdate']);
    Route::delete('/about-us', [AboutUsController::class, 'destroy']);
});
