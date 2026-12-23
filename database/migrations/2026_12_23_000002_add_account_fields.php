<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('rider')->index();
            }
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable();
            }
        });

        Schema::table('drivers', function (Blueprint $table) {
            if (! Schema::hasColumn('drivers', 'license_no')) {
                $table->string('license_no')->nullable();
            }
            if (! Schema::hasColumn('drivers', 'status')) {
                $table->string('status')->default('pending')->index();
            }
            if (! Schema::hasColumn('drivers', 'review_note')) {
                $table->string('review_note')->nullable();
            }
            if (! Schema::hasColumn('drivers', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
            if (! Schema::hasColumn('drivers', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone']);
        });
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn(['license_no', 'status', 'review_note', 'submitted_at', 'approved_at']);
        });
    }
};
