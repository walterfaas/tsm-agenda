<?php

use App\Http\Controllers\Api\DayController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\PushSubscriptionController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:api'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'show']);
    Route::get('/days', [DayController::class, 'index']);
    Route::get('/days/{day}/schedule', [ScheduleController::class, 'show']);

    Route::post('/devices', [DeviceController::class, 'store'])->middleware('throttle:30,1');
    Route::put('/devices/{uuid}/group', [DeviceController::class, 'updateGroup'])->middleware('throttle:30,1');

    Route::get('/push/config', [PushSubscriptionController::class, 'config']);
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])->middleware('throttle:20,1');
    Route::delete('/push/subscribe', [PushSubscriptionController::class, 'destroy'])->middleware('throttle:20,1');
});