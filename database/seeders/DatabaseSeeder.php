<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** The demo newspaper: its team, its sections and its articles. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([UserSeeder::class, CategorySeeder::class, PostSeeder::class]);
    }
}
