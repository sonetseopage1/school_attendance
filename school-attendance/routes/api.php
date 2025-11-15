<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\AttendanceController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function() {
    Route::apiResource('students', StudentController::class);
    Route::post('attendances/bulk', [AttendanceController::class, 'storeBulk']);
    Route::get('attendances/report/{month}/{class}', [AttendanceController::class, 'monthlyReport']);
});
