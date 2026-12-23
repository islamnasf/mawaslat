<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionPayment extends Model
{
    protected $fillable = [
        'driver_id', 'amount', 'method', 'reference', 'proof_path',
        'status', 'note', 'confirmed_by', 'confirmed_at',
    ];

    protected $casts = [
        'amount' => 'float',
        'confirmed_at' => 'datetime',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public static function owedFor(Driver $driver): float
    {
        $earned = (float) Ride::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->sum('commission');

        $paid = (float) static::where('driver_id', $driver->id)
            ->where('status', 'confirmed')
            ->sum('amount');

        return round(max(0, $earned - $paid), 2);
    }
}
