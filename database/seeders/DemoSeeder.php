<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Ride;
use App\Models\Setting;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Support\Pricing;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Setting::$defaults as $key => $value) {
            Setting::put($key, $value);
        }

        $riders = [
            ['name' => 'أحمد سيد', 'email' => 'ahmed@demo.test', 'phone' => '0100 111 2233'],
            ['name' => 'منى عبد الله', 'email' => 'mona@demo.test', 'phone' => '0101 222 3344'],
            ['name' => 'كريم فؤاد', 'email' => 'karim@demo.test', 'phone' => '0102 333 4455'],
        ];
        $riderModels = [];
        foreach ($riders as $r) {
            $riderModels[] = User::updateOrCreate(
                ['email' => $r['email']],
                ['name' => $r['name'], 'phone' => $r['phone'], 'role' => 'rider', 'password' => bcrypt('demo1234')]
            );
        }

        $drivers = [
            ['name' => 'محمود حسن', 'phone' => '01221002001', 'car' => 'تويوتا كورولا', 'color' => 'أبيض', 'plate' => 'س ط ص 4127', 'rating' => 4.9, 'lat' => 30.0550, 'lng' => 31.3600],
            ['name' => 'سيد إبراهيم', 'phone' => '01221002002', 'car' => 'شيفروليه أوبترا', 'color' => 'فضي', 'plate' => 'ر ن ع 8834', 'rating' => 4.7, 'lat' => 30.0450, 'lng' => 31.2350],
            ['name' => 'حسن علي', 'phone' => '01221002003', 'car' => 'هيونداي إلنترا', 'color' => 'أسود', 'plate' => 'ب ك ل 2291', 'rating' => 4.8, 'lat' => 30.0620, 'lng' => 31.2200],
            ['name' => 'إبراهيم مصطفى', 'phone' => '01221002004', 'car' => 'نيسان صني', 'color' => 'رمادي', 'plate' => 'م ح ر 5510', 'rating' => 4.6, 'lat' => 29.9650, 'lng' => 31.2600],
        ];
        $driverModels = [];
        foreach ($drivers as $d) {
            $user = User::updateOrCreate(
                ['email' => $d['phone'] . '@demo.test'],
                ['name' => $d['name'], 'phone' => $d['phone'], 'role' => 'driver', 'password' => bcrypt('demo1234')]
            );
            $driverModels[] = Driver::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'car_model' => $d['car'], 'car_color' => $d['color'], 'plate' => $d['plate'],
                    'rating' => $d['rating'], 'is_online' => true, 'lat' => $d['lat'], 'lng' => $d['lng'],
                    'balance' => 0, 'trips_count' => 0,
                ]
            );
        }

        $places = array_values(Pricing::PLACES);
        $count = count($places);

        for ($i = 0; $i < 34; $i++) {
            $from = $places[$i % $count];
            $to = $places[($i * 3 + 2) % $count];
            if ($from === $to) {
                $to = $places[($i + 4) % $count];
            }

            $daysAgo = intdiv($i, 5);
            $when = now()->subDays($daysAgo)->setTime(9 + ($i % 10), ($i * 7) % 60);
            $quote = Pricing::estimate($from['lat'], $from['lng'], $to['lat'], $to['lng']);

            $cancelled = $i % 9 === 4;
            $status = $cancelled ? 'cancelled' : 'completed';
            $driver = $driverModels[$i % count($driverModels)];

            $ride = Ride::create([
                'rider_id' => $riderModels[$i % count($riderModels)]->id,
                'driver_id' => $cancelled ? null : $driver->id,
                'pickup_name' => $from['name_ar'],
                'pickup_lat' => $from['lat'],
                'pickup_lng' => $from['lng'],
                'drop_name' => $to['name_ar'],
                'drop_lat' => $to['lat'],
                'drop_lng' => $to['lng'],
                'distance_km' => $quote['distance_km'],
                'duration_min' => $quote['duration_min'],
                'surge' => $quote['surge'],
                'fare' => $quote['fare'],
                'booking_fee' => $quote['booking_fee'],
                'commission' => $cancelled ? 0 : $quote['commission'],
                'driver_earning' => $cancelled ? 0 : $quote['driver_earning'],
                'status' => $status,
                'accepted_at' => $when->copy()->addMinutes(2),
                'started_at' => $cancelled ? null : $when->copy()->addMinutes(6),
                'completed_at' => $cancelled ? null : $when->copy()->addMinutes(6 + $quote['duration_min']),
                'cancelled_at' => $cancelled ? $when->copy()->addMinutes(3) : null,
                'cancelled_by' => $cancelled ? 'rider' : null,
                'rating' => $cancelled ? null : (4 + ($i % 2)),
                'created_at' => $when,
                'updated_at' => $when,
            ]);

            if (! $cancelled) {
                WalletTransaction::create([
                    'driver_id' => $driver->id,
                    'ride_id' => $ride->id,
                    'type' => 'earning',
                    'amount' => $quote['driver_earning'],
                    'note' => 'رحلة #' . $ride->id,
                    'created_at' => $ride->completed_at,
                    'updated_at' => $ride->completed_at,
                ]);
                $driver->increment('balance', $quote['driver_earning']);
                $driver->increment('trips_count');
            }
        }
    }
}
