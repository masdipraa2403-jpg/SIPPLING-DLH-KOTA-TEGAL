@extends('layouts.backend')

@section('title', 'Ekspor Laporan')

@section('content')

<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin-bidang.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Ekspor Laporan</span>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert-box alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div><strong>Gagal</strong><span>{{ session('error') }}</span></div>
            <button type="button" onclick="this.parentElement.remove()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-header-icon">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
            </div>
            <div>
                <h2 class="page-title">Ekspor Laporan Pengaduan</h2>
                <p class="page-subtitle">
                    Pilih rentang waktu untuk menampilkan dan mengekspor laporan pengaduan bidang Anda.
                </p>
            </div>
        </div>

        <form action="{{ route('admin-bidang.export.index') }}" method="GET" class="form-content">
            <div class="form-group">
                <label for="tanggal_mulai">
                    Tanggal Mulai <span>*</span>
                </label>

                <div class="input-wrapper">
                    <i class="bi bi-calendar-event"></i>
                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                        required
                    >
                </div>

                @error('tanggal_mulai')
                    <small class="form-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_akhir">
                    Tanggal Akhir <span>*</span>
                </label>

                <div class="input-wrapper">
                    <i class="bi bi-calendar-event"></i>
                    <input
                        type="date"
                        id="tanggal_akhir"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                        required
                    >
                </div>

                @error('tanggal_akhir')
                    <small class="form-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <div class="form-footer">
                <a href="{{ route('admin-bidang.export.index') }}" class="btn btn-secondary">
                    Reset
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                    Tampilkan Data
                </button>
            </div>
        </form>
    </div>

    @if(request('tanggal_mulai') && request('tanggal_akhir'))
        <div class="data-card export-result-card">
            <div class="data-card-header export-header">
                <div>
                    <h2 class="page-title">Laporan Pengaduan</h2>

                    <p class="page-subtitle">
                        Periode
                        {{ \Carbon\Carbon::parse(request('tanggal_mulai'))->translatedFormat('d F Y') }}
                        sampai
                        {{ \Carbon\Carbon::parse(request('tanggal_akhir'))->translatedFormat('d F Y') }}
                    </p>
                </div>

                @if(isset($pengaduans) && $pengaduans->count() > 0)
                    <div class="export-buttons">
                        <a
                            href="{{ route('admin-bidang.export.excel', [
                                'tanggal_mulai' => request('tanggal_mulai'),
                                'tanggal_akhir' => request('tanggal_akhir')
                            ]) }}"
                            class="btn btn-success"
                        >
                            <i class="bi bi-file-earmark-excel-fill"></i>
                            Ekspor Excel
                        </a>

                        <a
                            href="{{ route('admin-bidang.export.pdf', [
                                'tanggal_mulai' => request('tanggal_mulai'),
                                'tanggal_akhir' => request('tanggal_akhir')
                            ]) }}"
                            class="btn btn-danger"
                        >
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            Ekspor PDF
                        </a>
                    </div>
                @endif
            </div>

            @if(isset($pengaduans) && $pengaduans->count() > 0)
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>Pelapor</th>
                                <th>Judul Pengaduan</th>
                                <th>Kategori</th>
                                <th>Bidang</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pengaduans as $pengaduan)
                                <tr>
                                    <td>
                                        <span class="number-badge">
                                            {{ $loop->iteration }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="data-name">
                                            {{ $pengaduan->masyarakat->nama ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $pengaduan->judul }}
                                    </td>

                                    <td>
                                        {{ $pengaduan->kategori->nama_layanan ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $pengaduan->bidang->nama_bidang ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $pengaduan->lokasi }}
                                    </td>

                                    <td>
                                        @php
                                            $statusClass = match($pengaduan->status) {
                                                'diajukan'            => 'status-badge wait',
                                                'menunggu_penanganan' => 'status-badge waiting',
                                                'diproses'            => 'status-badge process',
                                                'selesai'             => 'status-badge success',
                                                'ditolak'             => 'status-badge rejected',
                                                default               => 'status-badge wait',
                                            };

                                            $statusLabel = match($pengaduan->status) {
                                                'diajukan'            => 'Diajukan',
                                                'menunggu_penanganan' => 'Menunggu Penanganan',
                                                'diproses'             => 'Diproses',
                                                'selesai'             => 'Selesai',
                                                'ditolak'             => 'Ditolak',
                                                default               => ucfirst($pengaduan->status),
                                            };
                                        @endphp

                                        <span class="{{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $pengaduan->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-cell">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-file-earmark-x"></i>
                        </div>

                        <h3>Belum Ada Data Laporan</h3>

                        <p>
                            Tidak terdapat data pengaduan pada rentang waktu
                            yang dipilih untuk bidang Anda.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    @endif

</div>

<style>
.export-result-card{margin-top:24px}
.export-header{display:flex;align-items:center;justify-content:space-between;gap:20px}
.export-buttons{display:flex;align-items:center;gap:10px;flex-shrink:0}
.export-buttons .btn{display:inline-flex;align-items:center;gap:7px}
.empty-cell{padding:50px 20px}
@media(max-width:768px){
    .export-header{align-items:flex-start;flex-direction:column}
    .export-buttons{width:100%;flex-direction:column}
    .export-buttons .btn{width:100%;justify-content:center}
}
</style>

@endsection