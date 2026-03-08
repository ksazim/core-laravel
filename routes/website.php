<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\SystemConrtoller;
use App\Http\Controllers\Api\Website\LandingPageController;
use App\Http\Controllers\Api\Website\UserEngagementController;
use App\Http\Controllers\Api\Website\ServicePageController;
use App\Http\Controllers\Api\Admin\AuthController;

// System
Route::prefix('system')->group(function () {
    Route::get('/programs', [SystemConrtoller::class, 'programs']);
    Route::get('/countries', [SystemConrtoller::class, 'countries']);
});


Route::get('landing-page', [LandingPageController::class, 'index']);
Route::get('faqs', [LandingPageController::class, 'faqs']);
Route::get('system', [LandingPageController::class, 'system']);
Route::get('programs', [LandingPageController::class, 'programs']);
Route::get('universities', [LandingPageController::class, 'universities']);
Route::get('program/{id}', [ServicePageController::class, 'program']);
Route::get('country/{id}', [ServicePageController::class, 'country']);
Route::get('offers', [LandingPageController::class, 'offers']);

Route::post('appointment', [UserEngagementController::class, 'appointment']);
Route::post('contact', [UserEngagementController::class, 'contact']);
Route::post('subscription', [UserEngagementController::class, 'subscription']);

Route::post('login', [AuthController::class, 'login']);
Route::get('logout', [AuthController::class, 'logout']);
