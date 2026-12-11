<?php

namespace App\Exports;

use App\Models\Pengaduan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PengaduanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Pengaduan::with(['masyarakat', 'kategori', 'bidang', 'penanganan.petugas'])
        ->latest()
        ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Pelapor',
            'Email',
            'No. HP',
            'Kode Pengajuan',
            'Jenis Pengajuan',
            'Judul',
            'Kategori',
            'Bidang',
            'Lokasi',
            'Deskripsi',
            'Status',
            'Petugas',
            'Catatan Penanganan'
        ];
    }

    public function map($pengaduan): array
    {
        $penanganan = $pengaduan->penanganan->last();
        return [
            $pengaduan->id,
            $pengaduan->created_at?->format('d-m-Y H:i'),
            $pengaduan->masyarakat->nama ?? '-',
            $pengaduan->masyarakat->email ?? '-',
            $pengaduan->masyarakat->no_hp ?? '-',
            $pengaduan->kode_pengajuan,
            $pengaduan->jenis_pengajuan,
            $pengaduan->judul,
            $pengaduan->kategori->nama_layanan ?? '-',
            $pengaduan->bidang->nama_bidang ?? '-',
            $pengaduan->lokasi,
            $pengaduan->deskripsi,
            ucfirst($pengaduan->status),
            $penanganan?->petugas->nama ?? '-',
            $penanganan?->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}
