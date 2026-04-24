<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Seeding 10000 users...');

        // Hapus semua user dulu agar tidak terjadi duplicate entry
        User::truncate();

        User::factory(10000)->create();
        $this->command->info('Seeding completed.');
    }
}
