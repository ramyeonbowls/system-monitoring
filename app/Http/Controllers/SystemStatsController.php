<?php

namespace App\Http\Controllers;

use App\Jobs\FetchServerStatsJob;
use Illuminate\Http\JsonResponse;

class SystemStatsController extends Controller
{
    public function cpuLoad(): JsonResponse
    {
        // Dispatch job ke queue
        FetchServerStatsJob::dispatch();

        return response()->json(['message' => 'Server stats fetching job dispatched successfully.']);
    }
}
