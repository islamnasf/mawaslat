<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'user_id', 'car_model', 'car_color', 'plate', 'rating', 'is_online',
        'trips_count', 'balance', 'lat', 'lng',
    ];

    protected $casts = [
        'is_online' => 'boolean',
        'rating' => 'float',
        'balance' => 'float',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rides()
    {
        return $this->hasMany(Ride::class);
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function activeRide()
    {
        return $this->rides()->whereIn('status', ['accepted', 'arriving', 'in_progress'])->latest()->first();
    }

    public function commissionToday(): float
    {
        return (float) $this->rides()
            ->where('status', 'completed')
            ->whereDate('completed_at', today())
            ->sum('commission');
    }
}
