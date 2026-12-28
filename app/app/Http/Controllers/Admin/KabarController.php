<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KabarKucing;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class KabarController extends Controller
{
    public function index(Request $request)
    {
        $query = KabarKucing::with(['kucing', 'user', 'pengajuan'])->latest();

        if ($request->query('filter') === 'belum') {
            $query->whereNull('balasan_admin');
        } elseif ($request->query('filter') === 'sakit') {
            $query->where('kondisi', 'sakit');
        }

        $kabar = $query->get();

        return view('admin.kabar.index', compact('kabar'));
    }

    public function show(KabarKucing $kabar)
    {
        $kabar->load(['kucing', 'user', 'pengajuan']);

        return view('admin.kabar.show', compact('kabar'));
    }

    public function balas(Request $request, KabarKucing $kabar)
    {
        $request->validate([
            'balasan_admin' => 'required|string|min:3|max:1000',
            'kondisi_kucing' => 'required|in:sehat,pemeriksaan',
            'catatan_pemeriksaan' => 'nullable|string|max:500',
        ], [
            'balasan_admin.required' => 'Tuliskan balasan untuk adopter.',
            'balasan_admin.min' => 'Balasan minimal 3 karakter.',
            'kondisi_kucing.required' => 'Pilih kondisi kucing.',
            'kondisi_kucing.in' => 'Pilihan kondisi tidak valid.',
        ]);

        $kabar->update([
            'balasan_admin' => $request->balasan_admin,
            'dibalas_at' => now(),
        ]);

        if ($kabar->kucing) {
            $kabar->kucing->update([
                'kondisi' => $request->kondisi_kucing,
                'catatan_pemeriksaan' => $request->kondisi_kucing === 'pemeriksaan'
                    ? $request->catatan_pemeriksaan
                    : null,
            ]);
        }

        Notifikasi::kirim(
            $kabar->id_user,
            'Balasan kabar ' . ($kabar->kucing->nama ?? 'kucing'),
            'Admin membalas kabar yang kamu kirim.',
            route('member.pengajuan.show', $kabar->id_pengajuan)
        );

        return redirect()->route('admin.kabar.show', $kabar->id)
            ->with('success', 'Balasan terkirim dan kondisi kucing diperbarui.');
    }
}
