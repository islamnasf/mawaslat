<?php

namespace App\Support;

use App\Models\Driver;
use App\Models\Setting;

class Pricing
{
    public const PLACES = [
        'nasr' => ['name_ar' => 'مدينة نصر', 'name_en' => 'Nasr City', 'lat' => 30.0511, 'lng' => 31.3656],
        'maadi' => ['name_ar' => 'المعادي', 'name_en' => 'Maadi', 'lat' => 29.9602, 'lng' => 31.2569],
        'zamalek' => ['name_ar' => 'الزمالك', 'name_en' => 'Zamalek', 'lat' => 30.0606, 'lng' => 31.2197],
        'heliopolis' => ['name_ar' => 'مصر الجديدة', 'name_en' => 'Heliopolis', 'lat' => 30.0919, 'lng' => 31.3236],
        'downtown' => ['name_ar' => 'وسط البلد', 'name_en' => 'Downtown', 'lat' => 30.0444, 'lng' => 31.2357],
        'mohandessin' => ['name_ar' => 'المهندسين', 'name_en' => 'Mohandessin', 'lat' => 30.0596, 'lng' => 31.2018],
        'tagamoa' => ['name_ar' => 'التجمع الخامس', 'name_en' => 'Fifth Settlement', 'lat' => 30.0080, 'lng' => 31.4290],
        'shubra' => ['name_ar' => 'شبرا الخيمة', 'name_en' => 'Shubra', 'lat' => 30.1000, 'lng' => 31.2500],
    ];

    public static function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(sqrt($a));
    }

    public static function surge(?int $hour = null): float
    {
        $hour = $hour ?? (int) now()->format('G');
        $peak = ($hour >= 7 && $hour < 10) || ($hour >= 16 && $hour < 19);
        $max = (float) Setting::get('max_surge');

        return $peak ? min($max, (float) Setting::get('peak_surge')) : 1.0;
    }

    public static function estimate(float $lat1, float $lng1, float $lat2, float $lng2, ?Driver $driver = null): array
    {
        $distance = round(self::haversine($lat1, $lng1, $lat2, $lng2) * 1.35, 2);
        $duration = max(4, (int) round($distance / 26 * 60));
        $surge = self::surge();

        $fare = (float) Setting::get('base_fare')
            + (float) Setting::get('per_km') * $distance
            + (float) Setting::get('per_min') * $duration;
        $fare = max((float) Setting::get('min_fare'), $fare) * $surge;
        $fare = round($fare, 2);

        $pct = (float) Setting::get('commission_pct');
        $commission = round($fare * $pct / 100, 2);

        if ($driver) {
            $cap = (float) Setting::get('daily_cap');
            $left = max(0, $cap - $driver->commissionToday());
            $commission = min($commission, $left);
        }

        $fee = (float) Setting::get('booking_fee');

        return [
            'distance_km' => $distance,
            'duration_min' => $duration,
            'surge' => $surge,
            'fare' => $fare,
            'booking_fee' => $fee,
            'total' => round($fare + $fee, 2),
            'commission' => $commission,
            'driver_earning' => round($fare - $commission, 2),
            'commission_pct' => $pct,
        ];
    }
}
