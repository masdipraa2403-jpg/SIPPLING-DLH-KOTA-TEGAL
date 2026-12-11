@extends('layouts.backend')
@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard Super Admin')
@section('content')

<div class="dashboard-container">
{{-- ===================================================== WELCOME ====================================================== --}}
<div class="dashboard-welcome">
    <div>
        <span class="welcome-label">Selamat datang kembali</span>
        <h2>{{ auth()->user()->nama }}</h2>
        <p>Pantau dan kelola sistem pengaduan lingkungan melalui dashboard Super Admin.</p>
    </div>
    <div class="welcome-icon">
        <i class="bi bi-buildings-fill"></i>
    </div>
</div>

{{-- ===================================================== STATISTIK UTAMA ====================================================== --}}
<div class="row g-4 mt-1">
    {{-- TOTAL PENGADUAN --}}
    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat-card">
            <div class="stat-icon"><i class="bi bi-chat-left-text-fill"></i></div>
            <div class="stat-content">
                <span>Total Pengaduan</span>
                <h3>{{ number_format($totalPengaduan) }}</h3>
            </div>
        </div>
    </div>

    {{-- TOTAL PENGGUNA --}}
    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat-card">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-content">
                <span>Total Pengguna</span>
                <h3>{{ number_format($totalUsers) }}</h3>
            </div>
        </div>
    </div>

    {{-- TOTAL BIDANG --}}
    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat-card">
            <div class="stat-icon"><i class="bi bi-diagram-3-fill"></i></div>
            <div class="stat-content">
                <span>Total Bidang</span>
                <h3>{{ number_format($totalBidang) }}</h3>
            </div>
        </div>
    </div>

    {{-- KATEGORI LAYANAN --}}
    <div class="col-xl-3 col-md-6">
        <div class="dashboard-stat-card">
            <div class="stat-icon"><i class="bi bi-tags-fill"></i></div>
            <div class="stat-content">
                <span>Kategori Layanan</span>
                <h3>{{ number_format($totalKategori) }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- ===================================================== GRAFIK + RINGKASAN ====================================================== --}}
<div class="row g-4 mt-1">

    {{-- GRAFIK STATUS --}}
    <div class="col-xl-7">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div class="dashboard-card-title">
                    <h5>Statistik Pengaduan</h5>
                    <span>Berdasarkan status pengaduan</span>
                </div>

                <div class="dashboard-chart-actions">
                    <form action="{{ route('superadmin.dashboard') }}" method="GET">
                        <select name="tahun"
                                class="chart-year-select"
                                onchange="this.form.submit()"
                                aria-label="Pilih tahun">
                            @foreach ($tahunTersedia as $itemTahun)
                                <option value="{{ $itemTahun }}"
                                    {{ (int) $tahun === (int) $itemTahun ? 'selected' : '' }}>
                                    {{ $itemTahun }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <button type="button"
                            class="chart-download-btn"
                            id="downloadStatusChart"
                            title="Download grafik"
                            aria-label="Download grafik">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
            </div>

            <div class="chart-container">
                <canvas id="statusPengaduanChart"></canvas>
            </div>
        </div>
    </div>

    {{-- RINGKASAN STATUS --}}
    <div class="col-xl-5">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div>
                    <h5>Ringkasan Pengaduan</h5>
                    <span>Kondisi pengaduan saat ini</span>
                </div>
            </div>

            <div class="status-list">
                <div class="status-item">
                    <div class="status-name">
                        <span class="status-dot wait"></span>
                        <span>Diajukan</span>
                    </div>
                    <strong>{{ $pengaduanDiajukan }}</strong>
                </div>

                <div class="status-item">
                    <div class="status-name">
                        <span class="status-dot waiting"></span>
                        <span>Menunggu Penanganan</span>
                    </div>
                    <strong>{{ $pengaduanMenungguPenanganan }}</strong>
                </div>

                <div class="status-item">
                    <div class="status-name">
                        <span class="status-dot process"></span>
                        <span>Diproses</span>
                    </div>
                    <strong>{{ $pengaduanDiproses }}</strong>
                </div>

                <div class="status-item">
                    <div class="status-name">
                        <span class="status-dot success"></span>
                        <span>Selesai</span>
                    </div>
                    <strong>{{ $pengaduanSelesai }}</strong>
                </div>

                <div class="status-item">
                    <div class="status-name">
                        <span class="status-dot rejected"></span>
                        <span>Ditolak</span>
                    </div>
                    <strong>{{ $pengaduanDitolak }}</strong>
                </div>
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
                    <span>Lima pengaduan terakhir yang masuk</span>
                </div>
                <a href="{{ route('superadmin.pengaduan.index') }}" class="dashboard-view-all">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Pengaduan</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Bidang</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengaduanTerbaru as $pengaduan)
                            <tr>
                                <td>
                                    <div class="complaint-title">
                                        <strong>{{ $pengaduan->judul }}</strong>
                                        <small>{{ Str::limit($pengaduan->lokasi, 45) }}</small>
                                    </div>
                                </td>

                                <td>{{ $pengaduan->masyarakat->nama ?? '-' }}</td>
                                <td>{{ $pengaduan->kategori->nama_layanan ?? '-' }}</td>
                                <td>{{ $pengaduan->bidang->nama_bidang ?? '-' }}</td>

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
                                    {{ $pengaduan->created_at ? $pengaduan->created_at->format('d M Y') : '-' }}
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

{{-- ===================================================== PENGADUAN PER BIDANG ====================================================== --}}
<div class="row g-4 mt-1">

    {{-- GRAFIK BIDANG --}}
    <div class="col-xl-8">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div class="dashboard-card-title">
                    <h5>Pengaduan Berdasarkan Bidang</h5>
                    <span>Jumlah pengaduan pada setiap bidang</span>
                </div>

                <div class="dashboard-chart-actions">

                    {{-- Filter Tahun --}}
                    <form action="{{ route('superadmin.dashboard') }}" method="GET">
                        <select name="tahun"
                                class="chart-year-select"
                                onchange="this.form.submit()"
                                aria-label="Pilih tahun">

                            @foreach ($tahunTersedia as $itemTahun)
                                <option value="{{ $itemTahun }}"
                                    {{ (int) $tahun === (int) $itemTahun ? 'selected' : '' }}>
                                    {{ $itemTahun }}
                                </option>
                            @endforeach

                        </select>
                    </form>

                    {{-- Download Grafik --}}
                    <button type="button"
                            class="chart-download-btn"
                            id="downloadBidangChart"
                            title="Download grafik"
                            aria-label="Download grafik">
                        <i class="bi bi-download"></i>
                    </button>

                </div>
            </div>

            <div class="chart-container">
                <canvas id="bidangPengaduanChart"></canvas>
            </div>
        </div>
    </div>

    {{-- INFORMASI SISTEM --}}
    <div class="col-xl-4">
        <div class="dashboard-card">
            <div class="dashboard-card-header">
                <div>
                    <h5>Informasi Sistem</h5>
                    <span>Ringkasan data SIPLING</span>
                </div>
            </div>

            <div class="system-summary">
                <div>
                    <span>Petugas</span>
                    <strong>{{ $totalPetugas }}</strong>
                </div>

                <div>
                    <span>Kepala Bidang</span>
                    <strong>{{ $totalKepalaBidang }}</strong>
                </div>

                <div>
                    <span>Admin Bidang</span>
                    <strong>{{ $totalAdminBidang }}</strong>
                </div>

                <div>
                    <span>Total Penanganan</span>
                    <strong>{{ $totalPenanganan }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    window.statusPengaduanData = @json($statusPengaduan);
    window.statusPengaduanTahun = @json($tahun);
    window.bidangLabelsData = @json($bidangLabels);
    window.bidangData = @json($bidangData);
    window.bidangPengaduanTahun = @json($tahun);
</script>
@endpush
@endsection