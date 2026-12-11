<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pengaduan SIPLING</title>
    <style>
        @page{size:A4 landscape;margin:15px}body{font-family:DejaVu Sans,sans-serif;font-size:9px;color:#222}h1{font-size:18px;text-align:center;margin:0 0 5px}h2{font-size:11px;text-align:center;font-weight:normal;margin:0 0 15px}.table{width:100%;border-collapse:collapse;table-layout:fixed}.table th,.table td{border:1px solid #333;padding:5px;vertical-align:top;word-wrap:break-word}.table th{background:#395194;color:#fff;text-align:center;font-weight:bold}.table tr:nth-child(even){background:#f5f5f5}.center{text-align:center}.status{font-weight:bold}.footer{margin-top:15px;font-size:8px;text-align:right}.w-no{width:3%}.w-date{width:7%}.w-pelapor{width:8%}.w-email{width:8%}.w-no-hp{width:6%}.w-kode-pengajuan{width:8%}.w-jenis-pengajuan{width:8%}.w-judul{width:10%}.w-kategori{width:8%}.w-bidang{width:8%}.w-lokasi{width:10%}.w-deskripsi{width:14%}.w-status{width:6%}.w-petugas{width:8%}.w-catatan{width:12%}
    </style>
</head>
<body>

    <h1>LAPORAN DATA PENGADUAN MASYARAKAT</h1>
    <h2>Sistem Informasi Pengaduan Lingkungan (SIPLING)</h2>

    <table class="table">
        <thead>
            <tr>
                <th class="w-no">No</th>
                <th class="w-date">Tanggal</th>
                <th class="w-pelapor">Pelapor</th>
                <th class="w-email">Email</th>
                <th class="w-no-hp">No. Hp</th>
                <th class="w-kode-pengajuan">Kode Pengajuan</th>
                <th class="w-jenis-pengajuan">Jenis Pengajuan</th>
                <th class="w-judul">Judul</th>
                <th class="w-kategori">Kategori</th>
                <th class="w-bidang">Bidang</th>
                <th class="w-lokasi">Lokasi</th>
                <th class="w-deskripsi">Deskripsi</th>
                <th class="w-status">Status</th>
                <th class="w-petugas">Petugas</th>
                <th class="w-catatan">Catatan Penanganan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pengaduans as $pengaduan)
                @php
                    $penanganan = $pengaduan->penanganan->last();
                @endphp

                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $pengaduan->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    <td>{{ $pengaduan->masyarakat->nama ?? '-' }}</td>
                    <td>{{ $pengaduan->masyarakat->email ?? '-' }}</td>
                    <td>{{ $pengaduan->masyarakat->no_hp ?? '-' }}</td>
                    <td>{{ $pengaduan->kode_pengajuan }}</td>
                    <td>{{ $pengaduan->jenis_pengajuan }}</td>
                    <td>{{ $pengaduan->judul }}</td>
                    <td>{{ $pengaduan->kategori->nama_layanan ?? '-' }}</td>
                    <td>{{ $pengaduan->bidang->nama_bidang ?? '-' }}</td>
                    <td>{{ $pengaduan->lokasi }}</td>
                    <td>{{ $pengaduan->deskripsi }}</td>
                    <td class="center status">{{ ucfirst($pengaduan->status) }}</td>
                    <td>{{ $penanganan?->petugas->nama ?? '-' }}</td>
                    <td>{{ $penanganan?->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="center">Belum ada data pengaduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d-m-Y H:i') }}
    </div>

</body>
</html>