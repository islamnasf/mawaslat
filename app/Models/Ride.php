<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    protected $fillable = [
        'rider_id', 'driver_id', 'pickup_name', 'pickup_lat', 'pickup_lng',
        'drop_name', 'drop_lat', 'drop_lng', 'distance_km', 'duration_min',
        'surge', 'fare', 'booking_fee', 'commission', 'driver_earning',
        'status', 'cancelled_by', 'cancel_reason', 'accepted_at', 'started_at',
        'completed_at', 'cancelled_at', 'rating',
    ];

    protected $casts = [
        'pickup_lat' => 'float', 'pickup_lng' => 'float',
        'drop_lat' => 'float', 'drop_lng' => 'float',
        'distance_km' => 'float', 'surge' => 'float', 'fare' => 'float',
        'booking_fee' => 'float', 'commission' => 'float', 'driver_earning' => 'float',
        'accepted_at' => 'datetime', 'started_at' => 'datetime',
        'completed_at' => 'datetime', 'cancelled_at' => 'datetime',
    ];

    public function rider()
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['requested', 'accepted', 'arriving', 'in_progress']);
    }

    public function statusLabel(): string
    {
        return __('ui.status.' . $this->status);
    }
}
