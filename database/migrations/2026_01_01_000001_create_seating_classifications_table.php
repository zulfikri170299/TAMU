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
        Schema::create('seating_classifications', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // VIP, TK 1, TK 2, TK 3, TK 4
            $table->string('code')->unique(); // VIP, TK1, TK2, TK3, TK4
            $table->text('description')->nullable();
            $table->integer('capacity')->nullable(); // Kuota tempat duduk
            $table->string('color_badge')->default('#3b82f6'); // Hex code / badge color
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seating_classifications');
    }
};
