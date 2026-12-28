<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('notifications:send-due')->everyMinute();
Schedule::command('tsm:process-sftp-triggers')->everyMinute();
Schedule::command('tsm:prune-old-data')->dailyAt('03:15');
