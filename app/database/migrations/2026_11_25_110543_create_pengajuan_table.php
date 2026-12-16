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
    Schema::create('pengajuan', function (Blueprint $table) {
        $table->id();
        $table->string('kode', 20)->unique();
        $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
        $table->foreignId('id_kucing')->constrained('kucing')->cascadeOnDelete();
        $table->string('no_hp', 20);
        $table->text('alamat');
        $table->string('jenis_tempat', 30);
        $table->string('pengalaman', 20);
        $table->text('alasan');
        $table->string('status', 20)->default('menunggu'); // menunggu, ditinjau, disetujui, ditolak, dibatalkan
        $table->text('catatan_admin')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};
