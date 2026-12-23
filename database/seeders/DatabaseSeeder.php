<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Real install: settings + admin account only. No demo data.
        $this->call(CoreSeeder::class);
    }
}
