<?php

namespace App\Exports;

use App\Models\Pengajuan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanBulananExport implements FromCollection, WithHeadings, WithMapping
{
    private $no = 0;
    private $bulan;
    private $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = (int) $bulan;
        $this->tahun = (int) $tahun;
    }

    public function collection()
    {
        return Pengajuan::with(['user', 'kucing'])
            ->where('status', 'selesai')
            ->whereMonth('diserahkan_at', $this->bulan)
            ->whereYear('diserahkan_at', $this->tahun)
            ->orderBy('diserahkan_at')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Kode Pengajuan', 'Nama Adopter', 'Email', 'No. HP', 'Alamat', 'Nama Kucing', 'Tanggal Serah Terima'];
    }

    public function map($p): array
    {
        return [
            ++$this->no,
            $p->kode,
            $p->user->nama ?? '-',
            $p->user->email ?? '-',
            $p->no_hp,
            $p->alamat,
            $p->kucing->nama ?? '-',
            $p->diserahkan_at ? $p->diserahkan_at->format('d-m-Y') : '-',
        ];
    }
}
