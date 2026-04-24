<?php

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SystemStatsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/cpu-load', [SystemStatsController::class, 'cpuLoad']);
Route::get('/api/users', function () {
    return Cache::remember('users.all', 60, function () {
        return User::all();
    });
});