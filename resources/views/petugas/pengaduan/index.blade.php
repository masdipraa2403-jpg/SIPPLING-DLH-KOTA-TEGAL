@extends('layouts.frontend')
@section('title', 'Pengaduan Masuk')
@section('content')
    <div class="frontend-report-header"></div>
    <section class="judul-halaman">
        <div class="container">
            <div class="subtitle">Petugas</div>
            <h1>Pengajuan <span>Masuk</span></h1>
            <div class="garis">
                <span></span>
            </div>
            <p>Pantau dan tindak lanjuti pengajuan pengaduan dan permohonan di <strong>{{ Auth::user()->bidang->nama_bidang ?? '-' }}</p>
        </div>
    </section>

    <div class="customer-page">
        <div class="customer-main">
            <div class="customer-container">
                @if(session('success'))
                    <div class="flash-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                <div class="customer-layout">
                    <aside class="customer-sidebar">

                        <div class="customer-sidebar-title">
                            <h2>Ringkasan</h2>
                        </div>

                        <div class="customer-summary">

                            <div class="summary-card summary-total">
                                <div class="summary-content">
                                    <span>Total</span>
                                    <strong>{{ $total }}</strong>
                                </div>
                            </div>

                            <div class="summary-card summary-menunggu">
                                <div class="summary-content">
                                    <span>Menunggu Penanganan</span>
                                    <strong>{{ $menunggu_penanganan }}</strong>
                                </div>
                            </div>

                            <div class="summary-card summary-diproses">
                                <div class="summary-content">
                                    <span>Diproses</span>
                                    <strong>{{ $diproses }}</strong>
                                </div>
                            </div>
                        </div>

                    </aside>

                    <main class="customer-content">
                        <div class="pengajuan-tabs">
                            <a
                                href="{{ request()->fullUrlWithQuery(['jenis' => 'pengaduan', 'page' => 1]) }}"
                                class="pengajuan-tab {{ request('jenis', 'pengaduan') === 'pengaduan' ? 'active' : '' }}"
                            >
                                Daftar Pengaduan
                            </a>

                            <a
                                href="{{ request()->fullUrlWithQuery(['jenis' => 'permohonan', 'page' => 1]) }}"
                                class="pengajuan-tab {{ request('jenis') === 'permohonan' ? 'active' : '' }}"
                            >
                                Daftar Permohonan
                            </a>
                        </div>
                        
                        <div class="pengaduan-list">
                            @forelse($pengaduan as $item)
                                @php
                                    $statusKey = strtolower($item->status);
                                    $jenis = $item->jenis_pengajuan ?? 'pengaduan';
                                    $isPermohonan = $jenis === 'permohonan';

                                    // Decode file yang disimpan dalam bentuk JSON
                                    $daftarFile = is_array($item->file)
                                        ? $item->file
                                        : json_decode($item->file ?? '', true);

                                    // Ambil file utama sesuai jenis pengajuan
                                    if (is_array($daftarFile)) {
                                        $fileUtama = data_get(
                                            $daftarFile,
                                            $isPermohonan
                                                ? 'dokumen_persyaratan.0'
                                                : 'bukti_pengaduan.0'
                                        );
                                    } else {
                                        // Mendukung data lama yang menyimpan satu path file
                                        $fileUtama = $item->file;
                                    }

                                    $urlFile = $fileUtama
                                        ? asset('storage/' . $fileUtama)
                                        : null;

                                    $ekstensi = $fileUtama
                                        ? strtolower(pathinfo($fileUtama, PATHINFO_EXTENSION))
                                        : '';

                                    $isGambar = in_array($ekstensi, [
                                        'jpg', 'jpeg', 'png', 'webp'
                                    ]);

                                    $isPdf = $ekstensi === 'pdf';
                                @endphp

                                <article class="pengaduan-card">
                                    {{-- Tanggal dan kode pengajuan --}}
                                    <div class="pengaduan-date">
                                        <div class="date-info">
                                            <i class="fa-regular fa-calendar"></i>
                                            <span>
                                                Dikirim
                                                {{ $item->created_at->translatedFormat('d F Y, H:i') }}
                                            </span>
                                        </div>

                                        <div class="kode-pengajuan">
                                            <span>{{ $item->kode_pengajuan ?? '-' }}</span>
                                        </div>
                                    </div>

                                    {{-- Judul --}}
                                    <div class="pengaduan-heading">
                                        <div class="pengaduan-title-wrapper">
                                            <h2 class="pengaduan-title">
                                                {{ $item->judul }}
                                            </h2>
                                        </div>
                                    </div>

                                    {{-- File utama --}}
                                    <div class="pengaduan-proof">
                                        @if($fileUtama && $isGambar)
                                            <div class="pengaduan-proof-image">
                                                <img
                                                    src="{{ $urlFile }}"
                                                    alt="Bukti {{ $item->judul }}"
                                                    loading="lazy"
                                                >
                                            </div>

                                        @elseif($fileUtama && $isPdf)
                                            <div class="pengaduan-proof-empty pdf-preview">
                                                <i class="fa-solid fa-file-pdf pdf-icon"></i>
                                                <a
                                                    href="{{ $urlFile }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    Buka dokumen PDF
                                                </a>
                                            </div>

                                        @elseif($fileUtama)
                                            <div class="pengaduan-proof-empty">
                                                <i class="fa-solid fa-file"></i>
                                                <a
                                                    href="{{ $urlFile }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    Buka File
                                                </a>
                                            </div>

                                        @else
                                            <div class="pengaduan-proof-empty">
                                                <i class="fa-regular fa-file"></i>
                                                <span>Tidak ada file yang tersedia.</span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Status dan tombol detail --}}
                                    <div class="pengaduan-card-bottom">
                                        <span class="status-badge status-{{ $statusKey }}">
                                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>

                                        <a
                                            class="customer-btn primary"
                                            href="{{ route('petugas.pengaduan.show', $item->id) }}"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                            Detail
                                        </a>
                                    </div>
                                </article>
                            @empty
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fa-regular {{ $jenisAktif === 'permohonan' ? 'fa-file-pdf' : 'fa-file-lines' }}"></i>
                                    </div>

                                    <h3>
                                        Belum ada
                                        {{ $jenisAktif === 'permohonan' ? 'permohonan' : 'pengaduan' }}
                                    </h3>

                                    <p>
                                        Data
                                        {{ $jenisAktif === 'permohonan' ? 'permohonan layanan' : 'pengaduan lingkungan' }}
                                        yang perlu ditangani belum tersedia di bidang Anda.
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        {{-- PAGINATION --}}
                        @if(method_exists($pengaduan, 'links'))
                            <div class="pagination-wrap">
                                {{ $pengaduan->links('pagination::bootstrap-5') }}
                            </div>
                        @endif
                    </main>
                </div>
            </div>
        </div>
    </div>
@endsection