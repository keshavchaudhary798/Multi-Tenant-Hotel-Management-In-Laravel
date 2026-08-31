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
        Schema::table('guests', function (Blueprint $table) {
            $table->string('id_proof_path')->nullable()->after('email');
            $table->boolean('is_vip')->default(false)->after('id_proof_path');
            $table->boolean('is_blacklisted')->default(false)->after('is_vip');
            $table->text('preferences')->nullable()->after('is_blacklisted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['id_proof_path', 'is_vip', 'is_blacklisted', 'preferences']);
        });
    }
};
