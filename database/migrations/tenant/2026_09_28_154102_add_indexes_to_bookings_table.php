<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->index('guest_id');
            $table->index('room_id');
            $table->index('check_in');
            $table->index('check_out');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['guest_id']);
            $table->dropIndex(['room_id']);
            $table->dropIndex(['check_in']);
            $table->dropIndex(['check_out']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });
    }
};
