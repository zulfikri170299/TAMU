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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('guest_code')->unique(); // Kode unik tamu misal: TMU-001
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('institution')->nullable(); // Instansi / Organisasi / Jabatan
            $table->foreignId('seating_classification_id')->nullable()->constrained('seating_classifications')->nullOnDelete();
            $table->string('seat_number')->nullable(); // Nomor kursi spesifik (misal: A-01, VIP-05)
            $table->string('attendance_status')->default('tidak_hadir'); // 'hadir', 'tidak_hadir'
            $table->timestamp('check_in_time')->nullable();
            $table->foreignId('check_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
