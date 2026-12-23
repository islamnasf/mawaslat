<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = ['driver_id', 'ride_id', 'type', 'amount', 'note'];

    protected $casts = ['amount' => 'float'];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
