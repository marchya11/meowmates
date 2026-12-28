<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\KabarKucing;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KabarController extends Controller
{
    public function store(Request $request, Pengajuan $pengajuan)
    {
        abort_if($pengajuan->id_user != Auth::id(), 403);

        if ($pengajuan->status !== 'selesai') {
            return back()->with('error', 'Kabar kucing bisa dikirim setelah serah terima selesai.');
        }

        $request->validate([
            'kondisi' => 'required|in:sehat,kurang_sehat,sakit',
            'catatan' => 'required|string|min:10|max:1000',
        ], [
            'kondisi.required' => 'Pilih kondisi kucing saat ini.',
            'kondisi.in' => 'Pilihan kondisi tidak valid.',
            'catatan.required' => 'Ceritakan kondisi kucingmu.',
            'catatan.min' => 'Catatan minimal 10 karakter.',
        ]);

        $kabar = KabarKucing::create([
            'id_pengajuan' => $pengajuan->id,
            'id_user' => Auth::id(),
            'id_kucing' => $pengajuan->id_kucing,
            'kondisi' => $request->kondisi,
            'catatan' => $request->catatan,
        ]);

        $kucing = $pengajuan->kucing;
        $namaKucing = $kucing->nama ?? 'kucing';

        if ($request->kondisi === 'sakit' && $kucing) {
            $kucing->update([
                'kondisi' => 'pemeriksaan',
                'catatan_pemeriksaan' => $request->catatan,
            ]);
        }

        $judul = $request->kondisi === 'sakit'
            ? 'Kabar: ' . $namaKucing . ' sakit, perlu diperiksa'
            : 'Kabar baru: ' . $namaKucing . ' (' . $kabar->label_kondisi . ')';

        Notifikasi::kirimKeAdmin(
            $judul,
            Auth::user()->nama . ' mengirim kabar tentang ' . $namaKucing . '.',
            route('admin.kabar.show', $kabar->id)
        );

        return redirect()->route('member.pengajuan.show', $pengajuan->id)
            ->with('success', 'Kabar terkirim. Terima kasih sudah mengabari.');
    }
}
