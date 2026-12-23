<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Boot data for a real install: settings + the admin account.
 * No demo riders, drivers or rides.
 */
class CoreSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::$defaults as $key => $value) {
            Setting::put($key, $value);
        }

        $email = mb_strtolower((string) env('ADMIN_EMAIL', 'admin@mawaslat.app'));

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'إدارة مواصلات',
                'phone' => env('ADMIN_PHONE', ''),
                'role' => 'admin',
                'password' => Hash::make((string) env('ADMIN_PASSWORD', 'Mawaslat!2026')),
                'email_verified_at' => now(),
            ]
        );
    }
}
