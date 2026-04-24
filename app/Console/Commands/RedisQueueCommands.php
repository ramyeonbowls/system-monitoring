<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class RedisQueueCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:redis-queue-commands';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Simpan data 60 detik
        Cache::put('name', 'Julian', 60);

        // Ambil data
        $name = Cache::get('name');
        $this->info("Name from cache: " . $name);

        // Ambil atau set
        $score = Cache::remember('score', 300, function () {
            return DB::table('users')->count();
        });
        
        $this->info("Score from cache: " . $score);
    }
}
