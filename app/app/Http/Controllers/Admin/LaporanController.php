<?php

namespace App\Http\Controllers\Admin;

use App\Exports\KucingDiadopsiExport;
use App\Exports\LaporanBulananExport;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function kucingExcel()
    {
        return Excel::download(new KucingDiadopsiExport, 'daftar-kucing-diadopsi.xlsx');
    }

    private function periode(Request $request)
    {
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        return [$bulan, $tahun];
    }

    private function dataLaporan($bulan, $tahun)
    {
        $pengadopsi = Pengajuan::with(['user', 'kucing'])
            ->where('status', 'selesai')
            ->whereMonth('diserahkan_at', $bulan)
            ->whereYear('diserahkan_at', $tahun)
            ->orderBy('diserahkan_at')
            ->get();

        $masuk = Pengajuan::whereMonth('created_at', $bulan)->whereYear('created_at', $tahun);

        $ringkasan = [
            'pengajuan_masuk' => (clone $masuk)->count(),
            'ditolak' => (clone $masuk)->where('status', 'ditolak')->count(),
            'dibatalkan' => (clone $masuk)->where('status', 'dibatalkan')->count(),
            'selesai' => $pengadopsi->count(),
            'adopter_unik' => $pengadopsi->pluck('id_user')->unique()->count(),
        ];

        return [$pengadopsi, $ringkasan];
    }

    public function index(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        [$pengadopsi, $ringkasan] = $this->dataLaporan($bulan, $tahun);

        $namaBulan = self::NAMA_BULAN;
        $daftarTahun = range(now()->year, now()->year - 4);

        return view('admin.laporan.index', compact(
            'pengadopsi', 'ringkasan', 'bulan', 'tahun', 'namaBulan', 'daftarTahun'
        ));
    }

    public function pdf(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);
        [$pengadopsi, $ringkasan] = $this->dataLaporan($bulan, $tahun);
        $periode = self::NAMA_BULAN[$bulan] . ' ' . $tahun;

        $pdf = Pdf::loadView('pdf.laporan_bulanan', compact('pengadopsi', 'ringkasan', 'periode'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-adopsi-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function excel(Request $request)
    {
        [$bulan, $tahun] = $this->periode($request);

        return Excel::download(
            new LaporanBulananExport($bulan, $tahun),
            'laporan-adopsi-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.xlsx'
        );
    }
}
