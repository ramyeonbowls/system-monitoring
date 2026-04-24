<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Health\Facades\Health;
use Spatie\Health\Checks\Checks\UsedDiskSpaceCheck;

class MonitorServerHealth extends Command
{
    protected $signature = 'health:monitor';
    protected $description = 'Check server health including Disk Space, CPU Load, and Memory Usage';

    public function handle()
    {
        $this->info("🩺 Running Health Checks...");

        // ✅ Disk Space Check
        $diskSpaceCheck = UsedDiskSpaceCheck::new()
            ->path('/')
            ->warnWhenFreeSpaceIsBelowGb(2)
            ->failWhenFreeSpaceIsBelowGb(1)
            ->run();

        /* $this->displayResult('Disk Space', $diskSpaceCheck->status);

        // ✅ CPU Load Check
        $cpuLoadCheck = CpuLoadCheck::new()
            ->warnWhenLoadIsHigherThan(2.0)
            ->failWhenLoadIsHigherThan(4.0)
            ->run();

        $this->displayResult('CPU Load', $cpuLoadCheck->status);

        // ✅ Memory Usage Check
        $memoryUsageCheck = MemoryUsageCheck::new()
            ->warnWhenUsageIsAbovePercentage(70)
            ->failWhenUsageIsAbovePercentage(90)
            ->run();

        $this->displayResult('Memory Usage', $memoryUsageCheck->status); */

        $this->info("✅ Health Checks Completed!");
    }

    /**
     * Display the result of each check
     */
    protected function displayResult($checkName, $status)
    {
        $statusText = match ($status) {
            'ok' => '<fg=green>OK</>',
            'warning' => '<fg=yellow>Warning</>',
            'failed' => '<fg=red>Failed</>',
            default => '<fg=gray>Unknown</>',
        };

        $this->line(" - $checkName: $statusText");
    }
}
