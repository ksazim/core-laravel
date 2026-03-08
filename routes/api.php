<?php

use Illuminate\Support\Facades\Route;

Route::get('/create-storage-link', function (Request $request) {
    try {
        Artisan::call('storage:link');
        return response()->json(['message' => 'Storage link created successfully'], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::prefix('/')->group(function () {
    require __DIR__ . '/website.php';
});

// Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
//     require __DIR__ . '/admin.php';
// });

Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
    require __DIR__ . '/admin.php';
});