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
        Schema::create('event_cars', function (Blueprint $table) {
            $table->id();
            $table->string('namaEvent');
            $table->time('waktuMulai');
            $table->time('waktuSelesai');
            $table->date('tanggalEvent');
            $table->string('tempatEvent');
            $table->string('gambarEvent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_cars');
    }
};
