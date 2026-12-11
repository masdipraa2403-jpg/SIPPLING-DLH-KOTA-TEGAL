@extends('layouts.backend')

@section('title', 'Dashboard kepala Bidang')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-welcome">
        <div>
            <span class="welcome-label">Selamat datang,</span>
            <h2>{{ $user->nama }}</h2>
            <p>Berikut ringkasan pengaduan yang masuk pada {{ $user->bidang->nama_bidang ?? 'bidang Anda' }}.</p>
        </div>
        <div class="welcome-icon">
            <i class="bi bi-clipboard-data-fill"></i>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-4 mt-1">

        {{-- Total Pengaduan --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-chat-left-text-fill"></i>
                </div>
                <div class="stat-content">
                    <span>Total Pengaduan</span>
                    <strong>{{ $totalPengaduan }}</strong>
                </div>
            </div>
        </div>

        {{-- Diajukan --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-send-fill"></i>
                </div>
                <div class="stat-content">
                    <span>Diajukan</span>
                    <strong>{{ $diajukan }}</strong>
                </div>
            </div>
        </div>

        {{-- Menunggu --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stat-content">
                    <span>Menunggu</span>
                    <strong>{{ $menunggu }}</strong>
                </div>
            </div>
        </div>

        {{-- Menunggu Penanganan --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div class="stat-content">
                    <span>Menunggu Penanganan</span>
                    <strong>{{ $menungguPenanganan }}</strong>
                </div>
            </div>
        </div>

        {{-- Diproses --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <div class="stat-content">
                    <span>Diproses</span>
                    <strong>{{ $diproses }}</strong>
                </div>
            </div>
        </div>

        {{-- Selesai --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-content">
                    <span>Selesai</span>
                    <strong>{{ $selesai }}</strong>
                </div>
            </div>
        </div>

        {{-- Ditolak --}}
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div class="stat-content">
                    <span>Ditolak</span>
                    <strong>{{ $ditolak }}</strong>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-stat-card">
                <div class="stat-icon"><i class="bi bi-chat-left-text-fill"></i></div>
                <div class="stat-content">
                    <span>Total Kategori</span>
                    <h3>{{ $totalKategori }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- ===================================================== PENGADUAN TERBARU ====================================================== --}}
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <div>
                        <h5>Pengaduan Terbaru</h5>
                        <span>5 laporan terbaru pada {{ $user->bidang->nama_bidang ?? 'bidang Anda' }}.</span>
                    </div>
                    <a href="{{ route('kepalabidang.pengaduan.index') }}" class="dashboard-view-all">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th width="60">No</th>
                                <th>Pengaduan</th>
                                <th>Pelapor</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pengaduanTerbaru as $pengaduan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="complaint-title">{{ $pengaduan->judul }}</></div>
                                    </td>
                                    <td>{{ $pengaduan->masyarakat->nama ?? '-' }}</td>
                                    <td>{{ $pengaduan->kategori->nama_layanan ?? '-' }}</td>
                                    <td>
                                        @if($pengaduan->status === 'diajukan')
                                            <span class="status-badge wait">Diajukan</span>
                                        @elseif($pengaduan->status === 'menunggu_penanganan')
                                            <span class="status-badge waiting">Menunggu Penanganan</span>
                                        @elseif($pengaduan->status === 'diproses')
                                            <span class="status-badge process">Diproses</span>
                                        @elseif($pengaduan->status === 'selesai')
                                            <span class="status-badge success">Selesai</span>
                                        @elseif($pengaduan->status === 'ditolak')
                                            <span class="status-badge rejected">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('kepalabidang.pengaduan.show', $pengaduan->id) }}" class="action-btn action-view" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-table">
                                        <i class="bi bi-inbox"></i>
                                        <span>Belum ada pengaduan.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="row g-4 mt-1">

        {{-- GRAFIK KATEGORI --}}
        <div class="col-xl-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <div class="dashboard-card-title">
                        <h5>Pengaduan Berdasarkan Kategori</h5>
                        <span>Data pengaduan {{ now()->translatedFormat('F Y') }} pada {{ $user->bidang->nama_bidang ?? 'bidang Anda' }}.</span>
                    </div>

                    <div class="dashboard-chart-actions">
                        <button type="button"
                                class="chart-download-btn"
                                onclick="downloadChart('kategoriChart', 'grafik-kategori')"
                                title="Download grafik"
                                aria-label="Download grafik">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                </div>

                <div class="chart-container">
                    @if(count($kategoriData))
                        <canvas id="kategoriChart"></canvas>
                    @else
                        <div class="empty-state">
                            <strong>Belum Ada Data</strong>
                            <p>Belum ada pengaduan pada bulan ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- GRAFIK BULANAN --}}
        <div class="col-xl-6">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <div class="dashboard-card-title">
                        <h5>Laporan Setiap Bulan</h5>
                        <span>Perkembangan laporan tahun {{ now()->year }}.</span>
                    </div>

                    <div class="dashboard-chart-actions">
                        <button type="button"
                                class="chart-download-btn"
                                onclick="downloadChart('bulananChart', 'grafik-laporan-bulanan')"
                                title="Download grafik"
                                aria-label="Download grafik">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                </div>

                <div class="chart-container">
                    <canvas id="bulananChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.grafikBulananLabels = @json($grafikBulananLabels);
    window.grafikBulananData = @json($grafikBulananData);
    window.kategoriLabels = @json($kategoriLabels);
    window.kategoriData = @json($kategoriData);
</script>
@endpush
@endsection