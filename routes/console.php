<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\FetchServerStatsJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new FetchServerStatsJob)->everyFiveSeconds()->sendOutputTo(storage_path('logs/scheduler.log'));;
Schedule::command('queue:work --once')->everyFiveSeconds()->runInBackground();