<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DayController;
use App\Http\Controllers\Admin\EventSettingController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\LessonGroupController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\NotificationCampaignController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\CronScheduleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/cron/schedule', CronScheduleController::class)->name('cron.schedule');

Route::middleware('app.active')->group(function () {
    Route::get('/', [AgendaController::class, 'index'])->name('agenda.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/settings', [EventSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [EventSettingController::class, 'update'])->name('settings.update');

    Route::resource('days', DayController::class)->except(['show']);
    Route::get('days/{day}/schedule', [DayController::class, 'schedule'])->name('days.schedule');
    Route::post('days/{day}/time-slots', [TimeSlotController::class, 'store'])->name('days.time-slots.store');
    Route::put('time-slots/{timeSlot}', [TimeSlotController::class, 'update'])->name('time-slots.update');
    Route::delete('time-slots/{timeSlot}', [TimeSlotController::class, 'destroy'])->name('time-slots.destroy');
    Route::post('time-slots/{timeSlot}/lessons', [LessonController::class, 'store'])->name('time-slots.lessons.store');
    Route::put('lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
    Route::delete('lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');

    Route::resource('lesson-groups', LessonGroupController::class)
        ->parameters(['lesson-groups' => 'lessonGroup'])
        ->except(['show']);
    Route::patch('lesson-groups/{lessonGroup}/move/{direction}', [LessonGroupController::class, 'move'])
        ->name('lesson-groups.move')
        ->where('direction', 'up|down');

    Route::resource('instructors', InstructorController::class)->except(['show']);
    Route::patch('instructors/{instructor}/move/{direction}', [InstructorController::class, 'move'])
        ->name('instructors.move')
        ->where('direction', 'up|down');

    Route::resource('locations', LocationController::class)->except(['show']);
    Route::patch('locations/{location}/move/{direction}', [LocationController::class, 'move'])
        ->name('locations.move')
        ->where('direction', 'up|down');

    Route::get('notifications', [NotificationCampaignController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [NotificationCampaignController::class, 'create'])->name('notifications.create');
    Route::post('notifications', [NotificationCampaignController::class, 'store'])->name('notifications.store');
    Route::post('notifications/{notificationCampaign}/send', [NotificationCampaignController::class, 'sendNow'])->name('notifications.send');
    Route::delete('notifications/{notificationCampaign}', [NotificationCampaignController::class, 'destroy'])->name('notifications.destroy');
});

Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';