<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $pengajuan->load(['kucing', 'user', 'kabar']);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function proses(Request $request, Pengajuan $pengajuan)
    {
        $pilihan = $pengajuan->statusBerikutnya();

        if (empty($pilihan)) {
            return back()->with('error', 'Pengajuan ini sudah final dan tidak bisa diubah lagi.');
        }

        if ($pengajuan->adaPermintaanBatal()) {
            return back()->with('error', 'Ada permintaan pembatalan dari adopter. Selesaikan dulu permintaan itu.');
        }

        $request->validate([
            'status' => ['required', Rule::in($pilihan)],
            'catatan_admin' => 'nullable|string|max:1000',
            'tanggal_serah_terima' => 'required_if:status,serah_terima|nullable|date|after_or_equal:today',
        ], [
            'status.required' => 'Status pengajuan harus dipilih.',
            'status.in' => 'Pilihan status tidak valid untuk tahap ini.',
            'tanggal_serah_terima.required_if' => 'Tanggal serah terima harus diisi.',
            'tanggal_serah_terima.date' => 'Format tanggal serah terima tidak benar.',
            'tanggal_serah_terima.after_or_equal' => 'Tanggal serah terima tidak boleh sebelum hari ini.',
        ]);

        $status = $request->status;
        $kucing = $pengajuan->kucing;

        if ($status === 'disetujui') {
            if (!$kucing || $kucing->status !== 'siap') {
                return back()->with('error', 'Kucing ini sudah dipesan atau diadopsi lewat pengajuan lain.');
            }
            if ($kucing->dalamPemeriksaan()) {
                return back()->with('error', 'Kucing ini sedang dalam pemeriksaan, belum bisa disetujui untuk diadopsi.');
            }
        }

        $data = [
            'status' => $status,
            'catatan_admin' => $request->catatan_admin,
        ];
        if ($status === 'serah_terima') {
            $data['tanggal_serah_terima'] = $request->tanggal_serah_terima;
        }
        if ($status === 'selesai') {
            $data['diserahkan_at'] = now();
        }
        $pengajuan->update($data);

        if ($kucing) {
            if (in_array($status, ['disetujui', 'serah_terima'])) {
                $kucing->update(['status' => 'dipesan']);
            } elseif ($status === 'selesai') {
                $kucing->update(['status' => 'diadopsi']);
            }
        }

        $namaKucing = $kucing->nama ?? 'kucing';
        $pesan = [
            'ditinjau' => 'Pengajuan adopsi ' . $namaKucing . ' sedang ditinjau admin.',
            'disetujui' => 'Pengajuan adopsi ' . $namaKucing . ' disetujui. Admin akan menentukan jadwal serah terima.',
            'ditolak' => 'Mohon maaf, pengajuan adopsi ' . $namaKucing . ' belum bisa disetujui.',
            'serah_terima' => 'Serah terima ' . $namaKucing . ' dijadwalkan pada '
                . ($pengajuan->tanggal_serah_terima ? $pengajuan->tanggal_serah_terima->format('d-m-Y') : '-')
                . '. Cetak bukti adopsi dan bawa saat serah terima.',
            'selesai' => 'Serah terima ' . $namaKucing . ' sudah selesai. Jangan lupa kirim kabar kondisi kucing secara berkala.',
        ];
        Notifikasi::kirim(
            $pengajuan->id_user,
            'Status pengajuan ' . $pengajuan->kode,
            $pesan[$status],
            route('member.pengajuan.show', $pengajuan->id)
        );

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', 'Status pengajuan ' . $pengajuan->kode . ' berhasil diperbarui.');
    }

    public function batalAdopsi(Request $request, Pengajuan $pengajuan)
    {
        if (!$pengajuan->bisaDibatalkanSetelahDisetujui()) {
            return back()->with('error', 'Pembatalan hanya untuk pengajuan yang sudah disetujui.');
        }

        $dariAdopter = $pengajuan->adaPermintaanBatal();

        $request->validate([
            'alasan_batal' => $dariAdopter ? 'nullable|string|max:1000' : 'required|string|min:10|max:1000',
            'catatan_admin' => 'nullable|string|max:1000',
        ], [
            'alasan_batal.required' => 'Alasan pembatalan harus diisi.',
            'alasan_batal.min' => 'Alasan pembatalan minimal 10 karakter.',
        ]);

        $data = [
            'status' => 'dibatalkan',
            'catatan_admin' => $request->catatan_admin ?: $pengajuan->catatan_admin,
        ];
        if (!$dariAdopter) {
            $data['alasan_batal'] = $request->alasan_batal;
            $data['batal_oleh'] = 'admin';
            $data['batal_diminta_at'] = now();
        }
        $pengajuan->update($data);

        if ($pengajuan->kucing) {
            $pengajuan->kucing->update(['status' => 'siap']);
        }

        Notifikasi::kirim(
            $pengajuan->id_user,
            'Adopsi ' . $pengajuan->kode . ' dibatalkan',
            $dariAdopter
                ? 'Permintaan pembatalanmu disetujui admin. Kucing kembali tersedia untuk diadopsi.'
                : 'Admin membatalkan adopsimu. Alasan: ' . $pengajuan->alasan_batal,
            route('member.pengajuan.show', $pengajuan->id)
        );

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', 'Adopsi ' . $pengajuan->kode . ' dibatalkan dan kucing kembali berstatus siap diadopsi.');
    }

    public function tolakBatal(Request $request, Pengajuan $pengajuan)
    {
        if (!$pengajuan->adaPermintaanBatal()) {
            return back()->with('error', 'Tidak ada permintaan pembatalan pada pengajuan ini.');
        }

        $request->validate([
            'catatan_admin' => 'required|string|min:5|max:1000',
        ], [
            'catatan_admin.required' => 'Tuliskan alasan menolak pembatalan.',
            'catatan_admin.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $pengajuan->update([
            'catatan_admin' => $request->catatan_admin,
            'alasan_batal' => null,
            'batal_oleh' => null,
            'batal_diminta_at' => null,
        ]);

        Notifikasi::kirim(
            $pengajuan->id_user,
            'Permintaan pembatalan ' . $pengajuan->kode . ' ditolak',
            'Admin menolak permintaan pembatalanmu. Catatan: ' . $request->catatan_admin,
            route('member.pengajuan.show', $pengajuan->id)
        );

        return redirect()
            ->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', 'Permintaan pembatalan ditolak dan adopter sudah dikabari.');
    }

    public function bukti(Pengajuan $pengajuan)
    {
        if (!$pengajuan->bolehCetakBukti()) {
            return back()->with('error', 'Bukti adopsi tersedia setelah status menunggu serah terima.');
        }

        $pengajuan->load(['kucing', 'user']);

        $pdf = Pdf::loadView('pdf.bukti_adopsi', compact('pengajuan'));

        return $pdf->stream('bukti-adopsi-' . $pengajuan->kode . '.pdf');
    }
}
