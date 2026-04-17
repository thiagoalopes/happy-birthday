<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment('Keep pedaling and celebrating life.');
})->purpose('Display an inspiring quote');

Schedule::command('birthday:generate-cards')->dailyAt('06:00');
