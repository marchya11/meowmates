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
        Schema::create('kucing', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->string('jenis_kelamin', 10); // Jantan / Betina
            $table->string('usia', 30);          // contoh: ± 8 bulan
            $table->string('warna_bulu', 50);
            $table->string('lokasi', 100);
            $table->string('kesehatan', 150);
            $table->string('karakter', 150);
            $table->text('cerita');
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('siap'); // siap / diadopsi
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kucing');
    }
};
