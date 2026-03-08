<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Admin\ServiceController;
use App\Http\Controllers\Api\Admin\CountryController;
use App\Http\Controllers\Api\Admin\Website\CarouselController;
use App\Http\Controllers\Api\Admin\Website\FaqController;
use App\Http\Controllers\Api\Admin\Website\OfferController;
use App\Http\Controllers\Api\Admin\AppointmentController;
use App\Http\Controllers\Api\Admin\ContactController;
use App\Http\Controllers\Api\Admin\SetupController;
use App\Http\Controllers\Api\Admin\ProgramController;
use App\Http\Controllers\Api\Admin\ProgramServiceController as GeneralService;
use App\Http\Controllers\Api\Admin\SpecializationController;
use App\Http\Controllers\Api\Admin\CounrtyProgramController;
use App\Http\Controllers\Api\Admin\UniversityController;

use App\Http\Controllers\Api\Admin\Country\ProgramEligibilityController;
use App\Http\Controllers\Api\Admin\Country\ProgramServiceController;
use App\Http\Controllers\Api\Admin\Country\ProgramResourceController;
use App\Http\Controllers\Api\Admin\Country\ProgramSpecializationController;
use App\Http\Controllers\Api\Admin\Country\ProgramApplicationProcessController;

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\DashboardController;

// Service
Route::prefix('services')->group(function () {
    Route::get('/', [ServiceController::class, 'list']);
    Route::get('/{id}', [ServiceController::class, 'single']);
    Route::post('/', [ServiceController::class, 'store']);
    Route::put('/{id}', [ServiceController::class, 'update']);
    Route::delete('/{id}', [ServiceController::class, 'destroy']);
});

// Program
Route::prefix('programs')->group(function () {
    Route::get('/', [ProgramController::class, 'list']);
    Route::get('/{id}', [ProgramController::class, 'single']);
    Route::post('/', [ProgramController::class, 'store']);
    Route::put('/{id}', [ProgramController::class, 'update']);
    Route::delete('/{id}', [ProgramController::class, 'destroy']);
});

// Program General Service
Route::prefix('general-program-services')->group(function () {
    Route::get('/{programId}', [GeneralService::class, 'list']);
    Route::get('/single/{id}', [GeneralService::class, 'single']);
    Route::post('/', [GeneralService::class, 'store']);
    Route::put('/{id}', [GeneralService::class, 'update']);
    Route::delete('/{id}', [GeneralService::class, 'destroy']);
});

// Specialization
Route::prefix('specializations')->group(function () {
    Route::get('/', [SpecializationController::class, 'list']);
    Route::get('/{id}', [SpecializationController::class, 'single']);
    Route::post('/', [SpecializationController::class, 'store']);
    Route::put('/{id}', [SpecializationController::class, 'update']);
    Route::delete('/{id}', [SpecializationController::class, 'destroy']);
});

// Country
Route::prefix('countries')->group(function () {
    Route::get('/', [CountryController::class, 'list']);
    Route::get('/{id}', [CountryController::class, 'single']);
    Route::post('/', [CountryController::class, 'store']);
    Route::put('/{id}', [CountryController::class, 'update']);
    Route::delete('/{id}', [CountryController::class, 'destroy']);
});

Route::prefix('universities')->group(function () {
    Route::get('/',        [UniversityController::class, 'list']);
    Route::get('/{id}',    [UniversityController::class, 'single']);
    Route::post('/',       [UniversityController::class, 'store']);
    Route::put('/{id}',   [UniversityController::class, 'update']); // POST for multipart/form-data with file
    Route::delete('/{id}', [UniversityController::class, 'destroy']);
});

// Country Program
Route::prefix('country-programs')->group(function () {
    Route::get('/{countryId}', [CounrtyProgramController::class, 'list']);
    Route::get('/single/{id}', [CounrtyProgramController::class, 'single']);
    Route::post('/', [CounrtyProgramController::class, 'store']);
    Route::put('/{id}', [CounrtyProgramController::class, 'update']);
    Route::delete('/{id}', [CounrtyProgramController::class, 'destroy']);
});

// Country Program Eligibility
Route::prefix('country-program-eligibilities')->group(function () {
    Route::get('/', [ProgramEligibilityController::class, 'list']);
    Route::post('/', [ProgramEligibilityController::class, 'store']);
    Route::put('/{id}', [ProgramEligibilityController::class, 'update']);
    Route::delete('/{id}', [ProgramEligibilityController::class, 'destroy']);
});

// Country Program Service
Route::prefix('country-program-services')->group(function () {
    Route::get('/', [ProgramServiceController::class, 'list']);
    Route::post('/', [ProgramServiceController::class, 'store']);
    Route::put('/{id}', [ProgramServiceController::class, 'update']);
    Route::delete('/{id}', [ProgramServiceController::class, 'destroy']);
});

// Country Program Application Process
Route::prefix('country-program-application-process')->group(function () {
    Route::get('/', [ProgramApplicationProcessController::class, 'list']);
    Route::post('/', [ProgramApplicationProcessController::class, 'store']);
    Route::put('/{id}', [ProgramApplicationProcessController::class, 'update']);
    Route::delete('/{id}', [ProgramApplicationProcessController::class, 'destroy']);
});

// Country Program Resources
Route::prefix('country-program-resources')->group(function () {
    Route::get('/', [ProgramResourceController::class, 'list']);
    Route::post('/', [ProgramResourceController::class, 'store']);
    Route::put('/{id}', [ProgramResourceController::class, 'update']);
    Route::delete('/{id}', [ProgramResourceController::class, 'destroy']);
});

// Country Program Specialization
Route::prefix('country-program-specialization')->group(function () {
    Route::get('/', [ProgramSpecializationController::class, 'list']);
    Route::post('/', [ProgramSpecializationController::class, 'store']);
    Route::put('/{id}', [ProgramSpecializationController::class, 'update']);
    Route::delete('/{id}', [ProgramSpecializationController::class, 'destroy']);
});

// Carousel
Route::prefix('carousel')->group(function () {
    Route::get('/', [CarouselController::class, 'list']);
    Route::get('/{id}', [CarouselController::class, 'single']);
    Route::post('/', [CarouselController::class, 'store']);
    Route::put('/{id}', [CarouselController::class, 'update']);
    Route::delete('/{id}', [CarouselController::class, 'destroy']);
});

// Faq
Route::prefix('faqs')->group(function () {
    Route::get('/', [FaqController::class, 'list']);
    Route::get('/{id}', [FaqController::class, 'single']);
    Route::post('/', [FaqController::class, 'store']);
    Route::put('/{id}', [FaqController::class, 'update']);
    Route::delete('/{id}', [FaqController::class, 'destroy']);
});

// Offer
Route::prefix('offers')->group(function () {
    Route::get('/', [OfferController::class, 'list']);
    Route::get('/{id}', [OfferController::class, 'single']);
    Route::post('/', [OfferController::class, 'store']);
    Route::put('/{id}', [OfferController::class, 'update']);
    Route::delete('/{id}', [OfferController::class, 'destroy']);
});

// Appointmenta
Route::prefix('appointments')->group(function () {
    Route::get('/', [AppointmentController::class, 'list']);
    Route::get('/{id}', [AppointmentController::class, 'single']);
    Route::post('/', [AppointmentController::class, 'store']);
    Route::put('/{id}', [AppointmentController::class, 'update']);
    Route::delete('/{id}', [AppointmentController::class, 'destroy']);
});

// Contacts
Route::prefix('contacts')->group(function () {
    Route::get('/', [ContactController::class, 'list']);
    Route::get('/{id}', [ContactController::class, 'single']);
    Route::post('/', [ContactController::class, 'store']);
    Route::put('/{id}', [ContactController::class, 'update']);
    Route::delete('/{id}', [ContactController::class, 'destroy']);
});

// Settings 
Route::prefix('settings')->group(function () {
    Route::get('/', [SetupController::class, 'show']);
    Route::post('/update', [SetupController::class, 'store']);
});

// User Settings 
Route::prefix('user')->group(function () {
    Route::get('/', [AuthController::class, 'user']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/update', [AuthController::class, 'updateUser']);
});

Route::post('/logout', [AuthController::class, 'logout']);

// User Settings 
Route::prefix('dashboard')->group(function () {
    Route::get('/stats', [DashboardController::class, 'stats']);
    Route::get('/appointments', [DashboardController::class, 'appointments']);
});
