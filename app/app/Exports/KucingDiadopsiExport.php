<?php

namespace App\Exports;

use App\Models\Kucing;
use App\Models\Pengajuan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KucingDiadopsiExport implements FromCollection, WithHeadings, WithMapping
{
    private $no = 0;

    public function collection()
    {
        return Kucing::where('status', 'diadopsi')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Kucing', 'Jenis Kelamin', 'Usia', 'Warna Bulu', 'Lokasi', 'Nama Adopter', 'Kode Pengajuan'];
    }

    public function map($kucing): array
    {
        $pengajuan = Pengajuan::with('user')
            ->where('id_kucing', $kucing->id)
            ->where('status', 'disetujui')
            ->first();

        return [
            ++$this->no,
            $kucing->nama,
            $kucing->jenis_kelamin,
            $kucing->usia,
            $kucing->warna_bulu,
            $kucing->lokasi,
            $pengajuan ? $pengajuan->user->nama : '-',
            $pengajuan ? $pengajuan->kode : '-',
        ];
    }
}