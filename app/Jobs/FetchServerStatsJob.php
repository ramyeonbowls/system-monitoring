<?php

namespace App\Jobs;

use App\Events\ServerStatusUpdated;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class FetchServerStatsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Load average
        $load = sys_getloadavg();
        $coreCount = (int) shell_exec('nproc');
        $cpuLoadPercent = round(($load[0] / $coreCount) * 100, 2);

        // Memory info
        $meminfo = file_get_contents('/proc/meminfo');
        preg_match('/MemTotal:\s+(\d+)/', $meminfo, $memTotal);
        preg_match('/MemAvailable:\s+(\d+)/', $meminfo, $memAvailable);
        preg_match('/SwapTotal:\s+(\d+)/', $meminfo, $swapTotal);
        preg_match('/SwapFree:\s+(\d+)/', $meminfo, $swapFree);

        $memTotalMB = round($memTotal[1] / 1024, 2);
        $memAvailableMB = round($memAvailable[1] / 1024, 2);
        $memUsedMB = $memTotalMB - $memAvailableMB;
        $swapTotalMB = round($swapTotal[1] / 1024, 2);
        $swapFreeMB = round($swapFree[1] / 1024, 2);
        $swapUsedMB = $swapTotalMB - $swapFreeMB;

        // Uptime
        $uptime = trim(shell_exec('uptime -p') ?? '');

        // Hostname
        $hostname = gethostname();

        // OS Info
        $os = php_uname();

        // CPU Info
        $cpuInfo = trim(preg_replace('/^.*: /', '', shell_exec('cat /proc/cpuinfo | grep "model name" | uniq') ?? ''));

        // Disk Info
        $diskInfo = preg_split('/\s+/', shell_exec('df -h /') ?? '');

        // Crontab Info
        $crontab = trim(shell_exec('crontab -l 2>&1') ?? '');

        // Cron Error Log (contoh untuk Ubuntu/Debian)
        $cronErrorLog = trim(shell_exec('grep CRON /var/log/syslog | tail -n 5') ?? '');

        // Cron Jobs Running (process yang sedang dijalankan oleh cron)
        $cronJobsRunning = trim(shell_exec("ps -eo pid,etime,cmd | grep CRON | grep -v grep") ?? '');

        // Cek status apache2 (untuk Debian/Ubuntu)
        // Untuk CentOS/RedHat, ganti 'apache2' menjadi 'httpd'
        $apacheStatus = trim(shell_exec('systemctl is-active apache2') ?? '') === 'active';

        // Set status dinamis
        $serverStatus = $apacheStatus ? 'online' : 'apache-down';

        $queueStatus = shell_exec("pgrep -f 'artisan queue:work' || pgrep -f 'artisan queue:listen'");
        $isQueueActive = !empty(trim($queueStatus));
        $queueProcessDetail = shell_exec("ps -eo pid,etime,cmd | grep 'artisan queue:work' | grep -v grep");

        // Broadcasting event
        event(new ServerStatusUpdated([
            'load' => $load[0],
            'load_percent' => $cpuLoadPercent,
            'core_count' => $coreCount,
            'cpu' => $cpuInfo,
            'memory' => [
                'total_mb' => $memTotalMB,
                'used_mb' => $memUsedMB,
                'available_mb' => $memAvailableMB,
            ],
            'swap' => [
                'total_mb' => $swapTotalMB,
                'used_mb' => $swapUsedMB,
                'free_mb' => $swapFreeMB,
            ],
            'disk' => [
                'total' => $diskInfo[8] ?? null,
                'used' => $diskInfo[9] ?? null,
                'available' => $diskInfo[10] ?? null,
                'use_percentage' => $diskInfo[11] ?? null,
            ],
            'uptime' => $uptime,
            'hostname' => $hostname,
            'os' => $os,
            'crontab' => $crontab,
            'cron_error_log' => $cronErrorLog,
            'cron_jobs_running' => $cronJobsRunning,
            'server_status' => $serverStatus,
            'queue_worker_id' => $queueStatus,
            'queue_worker_active' => $isQueueActive,
            'queue_worker_raw' => $queueProcessDetail,
        ]));
    }
}
