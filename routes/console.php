<?php

use App\Jobs\BiletAPIUpdateLocation;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new BiletAPIUpdateLocation())->daily();

// Генерация sitemap.xml каждый день в 2:00
Schedule::command('sitemap:generate')->dailyAt('02:00');