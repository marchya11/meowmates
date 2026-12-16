<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with(['kucing', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuan = $query->get();

        return view('admin.pengajuan.index', compact('pengajuan'));
    }

    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load(['kucing', 'user']);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function proses(Request $request, Pengajuan $pengajuan)
    {
        $request->validate([
            'status' => 'required|in:ditinjau,disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ], [
            'status.required' => 'Status pengajuan harus dipilih.',
            'status.in' => 'Pilihan status tidak valid.',
        ]);

        if (in_array($pengajuan->status, ['disetujui', 'ditolak', 'dibatalkan'])) {
            return back()->with('error', 'Pengajuan ini sudah final dan tidak bisa diubah lagi.');
        }

        $pengajuan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        if ($request->status === 'disetujui' && $pengajuan->kucing) {
            $pengajuan->kucing->update(['status' => 'diadopsi']);
        }

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', 'Status pengajuan ' . $pengajuan->kode . ' berhasil diperbarui.');
    }

    public function bukti(Pengajuan $pengajuan)
    {
        if ($pengajuan->status != 'disetujui') {
            return back()->with('error', 'Bukti hanya tersedia untuk pengajuan yang sudah disetujui.');
        }

        $pengajuan->load(['kucing', 'user']);

        $pdf = Pdf::loadView('pdf.bukti_adopsi', compact('pengajuan'));

        return $pdf->stream('bukti-adopsi-' . $pengajuan->kode . '.pdf');
    }
}