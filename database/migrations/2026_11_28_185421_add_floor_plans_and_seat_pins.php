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
        Schema::table('events', function (Blueprint $table): void {
            $table->string('floor_plan_path')->nullable();
        });

        Schema::table('guests', function (Blueprint $table): void {
            $table->json('seat_pin')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table): void {
            $table->dropColumn('seat_pin');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropColumn('floor_plan_path');
        });
    }
};
