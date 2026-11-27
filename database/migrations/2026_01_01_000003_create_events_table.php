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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Kegiatan
            $table->date('event_date')->nullable(); // Tanggal Kegiatan
            $table->string('location')->nullable(); // Tempat / Lokasi Acara
            $table->text('description')->nullable(); // Keterangan Acara
            $table->boolean('is_active')->default(true); // Status Kegiatan Aktif
            $table->timestamps();
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->foreignId('event_id')->nullable()->after('id')->constrained('events')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropColumn('event_id');
        });

        Schema::dropIfExists('events');
    }
};
