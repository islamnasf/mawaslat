<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('rider');
            $t->string('phone')->nullable();
        });

        Schema::create('drivers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('car_model');
            $t->string('car_color')->default('');
            $t->string('plate');
            $t->decimal('rating', 2, 1)->default(4.8);
            $t->boolean('is_online')->default(true);
            $t->integer('trips_count')->default(0);
            $t->decimal('balance', 10, 2)->default(0);
            $t->decimal('lat', 10, 6)->nullable();
            $t->decimal('lng', 10, 6)->nullable();
            $t->timestamps();
        });

        Schema::create('rides', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rider_id')->constrained('users');
            $t->foreignId('driver_id')->nullable()->constrained('drivers');
            $t->string('pickup_name');
            $t->decimal('pickup_lat', 10, 6);
            $t->decimal('pickup_lng', 10, 6);
            $t->string('drop_name');
            $t->decimal('drop_lat', 10, 6);
            $t->decimal('drop_lng', 10, 6);
            $t->decimal('distance_km', 6, 2);
            $t->integer('duration_min');
            $t->decimal('surge', 3, 2)->default(1);
            $t->decimal('fare', 10, 2);
            $t->decimal('booking_fee', 10, 2)->default(0);
            $t->decimal('commission', 10, 2)->default(0);
            $t->decimal('driver_earning', 10, 2)->default(0);
            $t->string('status')->default('requested');
            $t->string('cancelled_by')->nullable();
            $t->string('cancel_reason')->nullable();
            $t->timestamp('accepted_at')->nullable();
            $t->timestamp('started_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamp('cancelled_at')->nullable();
            $t->unsignedTinyInteger('rating')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('value');
            $t->timestamps();
        });

        Schema::create('wallet_transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('driver_id')->constrained('drivers')->cascadeOnDelete();
            $t->foreignId('ride_id')->nullable();
            $t->string('type');
            $t->decimal('amount', 10, 2);
            $t->string('note')->default('');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('rides');
        Schema::dropIfExists('drivers');
    }
};
