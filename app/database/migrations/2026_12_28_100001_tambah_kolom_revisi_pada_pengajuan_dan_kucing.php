<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->date('tanggal_serah_terima')->nullable()->after('catatan_admin');
            $table->timestamp('diserahkan_at')->nullable()->after('tanggal_serah_terima');
            $table->text('alasan_batal')->nullable()->after('diserahkan_at');
            $table->string('batal_oleh', 10)->nullable()->after('alasan_batal');
            $table->timestamp('batal_diminta_at')->nullable()->after('batal_oleh');
        });

        Schema::table('kucing', function (Blueprint $table) {
            $table->string('kondisi', 20)->default('sehat')->after('status');
            $table->text('catatan_pemeriksaan')->nullable()->after('kondisi');
        });

        DB::table('pengajuan')
            ->where('status', 'disetujui')
            ->update([
                'status' => 'selesai',
                'diserahkan_at' => DB::raw('updated_at'),
                'tanggal_serah_terima' => DB::raw('DATE(updated_at)'),
            ]);
    }

    public function down(): void
    {
        DB::table('pengajuan')->where('status', 'selesai')->update(['status' => 'disetujui']);
        DB::table('pengajuan')->whereIn('status', ['serah_terima'])->update(['status' => 'disetujui']);

        Schema::table('kucing', function (Blueprint $table) {
            $table->dropColumn(['kondisi', 'catatan_pemeriksaan']);
        });

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn([
                'tanggal_serah_terima', 'diserahkan_at',
                'alasan_batal', 'batal_oleh', 'batal_diminta_at',
            ]);
        });
    }
};
