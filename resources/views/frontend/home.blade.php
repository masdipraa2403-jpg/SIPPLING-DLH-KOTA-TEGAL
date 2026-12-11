@extends('layouts.frontend')

@section('title', 'Beranda - SIPLING')

@section('content')

{{-- HERO --}}
<section class="frontend-hero">
    <div class="frontend-container">
        <div class="frontend-hero-content">
            <div class="frontend-hero-badge">
                <i class="fa-solid fa-leaf"></i>
                Dinas Lingkungan Hidup Kota Tegal
            </div>
            <h1 class="frontend-hero-title">
                Pengaduan dan Permohonan,
                <span>Layanan Lingkungan.</span>
            </h1>
            <p class="frontend-hero-description">
                SIPPLING (Sistem Pengaduan & Permohonan Lingkungan) merupakan
                platform digital Dinas Lingkungan Hidup Kota Tegal yang
                memudahkan masyarakat menyampaikan pengaduan permasalahan
                lingkungan sekaligus mengajukan layanan secara online,
                seperti permohonan peminjaman lahan taman dan layanan
                lingkungan lainnya.
            </p>
            <div class="frontend-hero-actions">
                <a href="{{ route('login') }}" class="frontend-primary-btn">
                    <i class="fa-solid fa-paper-plane"></i>
                    Buat Pengaduan
                </a>
                <a href="{{ route('pelayanan') }}" class="frontend-secondary-btn">
                    Lihat Layanan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="statistics">
    <div class="statistics-container">
        <div class="stat">
            <strong>{{ number_format($statistics['total'] ?? 0, 0, ',', '.') }}</strong>
            <span>Total Pengaduan</span>
        </div>
        <div class="stat">
            <strong>{{ number_format($statistics['submitted'] ?? 0, 0, ',', '.') }}</strong>
            <span>Menunggu Penanganan</span>
        </div>
        <div class="stat">
            <strong>{{ number_format($statistics['processing'] ?? 0, 0, ',', '.') }}</strong>
            <span>Sedang Ditangani</span>
        </div>
        <div class="stat">
            <strong>{{ number_format($statistics['completed'] ?? 0, 0, ',', '.') }}</strong>
            <span>Telah Selesai</span>
        </div>
    </div>
</section>

{{-- BIDANG PENANGANAN --}}
<section class="section home-fields">
    <div class="container">
        <div class="fields-layout">

            {{-- CARD BIDANG DI SEBELAH KIRI --}}
            <div class="field-grid">
                @foreach($bidangs as $index => $bidang)
                    @php
                        $namaBidang = strtolower($bidang->nama_bidang);

                        if (str_contains($namaBidang, 'ppklh')) {
                            $icon = 'fa-seedling';
                        } elseif (str_contains($namaBidang, 'pplh')) {
                            $icon = 'fa-leaf';
                        } elseif (str_contains($namaBidang, 'pslb3')) {
                            $icon = 'fa-recycle';
                        } elseif (str_contains($namaBidang, 'uptd') || str_contains($namaBidang, 'lab')) {
                            $icon = 'fa-flask';
                        } else {
                            $icon = 'fa-building';
                        }
                    @endphp

                    <a href="{{ route('pelayanan') }}" class="field-card">
                        <div class="field-card-top">
                            <div class="field-card-icon">
                                <i class="fa-solid {{ $icon }}"></i>
                            </div>

                            <div class="field-card-number">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>

                        <div class="field-card-content">
                            <h3>{{ $bidang->nama_bidang }}</h3>
                            <p>
                                {{ $bidang->deskripsi_bidang}}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- JUDUL DI SEBELAH KANAN --}}
            <div class="fields-heading">
                <div class="section-label">
                    <span></span>
                   BIDANG PENANGANAN & PELAYANAN
                </div>

                <h2>
                    Satu platform,
                    <span>dua kebutuhan lingkungan.</span>
                </h2>

                <p>
                    SIPPLING memudahkan masyarakat Kota Tegal menyampaikan
                    pengaduan permasalahan lingkungan serta Permohonan layanan
                    lingkungan secara online. Setiap pengaduan dan permohonan
                    diarahkan kepada bidang terkait di Dinas Lingkungan Hidup
                    Kota Tegal untuk ditindaklanjuti sesuai jenis layanannya.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- SEBELUM MENYAMPAIKAN PENGADUAN --}}
<section class="section home-report-guide">
    <div class="container">
        <div class="report-guide-wrapper">
            <div class="report-guide-intro">
                <div class="section-label">
                    <span></span>
                    PANDUAN LAYANAN SIPPLING
                </div>
                <h2>
                    Sampaikan aduan
                    <span>atau permohonan layanan.</span>
                </h2>
                <p>
                    Ikuti langkah yang sesuai dengan kebutuhan Anda.
                    Lengkapi informasi dan dokumen agar pengaduan
                    maupun permohonan layanan dapat dipahami dan
                    ditindaklanjuti oleh bidang terkait.
                </p>
                <a href="{{ route('login') }}" class="guide-button">
                    Mulai Buat Pengaduan
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="report-guide-list">
                <div class="guide-item">
                    <div class="guide-number">01</div>
                    <div>
                        <h3>Pilih jenis layanan</h3>
                        <p>Tentukan apakah Anda ingin menyampaikan pengaduan atau mengajukan layanan lingkungan.</p>
                    </div>
                </div>
                <div class="guide-item">
                    <div class="guide-number">02</div>
                    <div>
                        <h3>Lengkapi informasi</h3>
                        <p>Isi data, lokasi, dan keterangan sesuai dengan kebutuhan pengaduan atau pengajuan..</p>
                    </div>
                </div>
                <div class="guide-item">
                    <div class="guide-number">03</div>
                    <div>
                        <h3>Unggah dokumen pendukung</h3>
                        <p>Sertakan foto untuk pengaduan atau dokumen persyaratan sesuai jenis layanan yang diajukan.</p>
                    </div>
                </div>
                <div class="guide-item">
                    <div class="guide-number">04</div>
                    <div>
                        <h3>Periksa sebelum dikirim</h3>
                        <p>Pastikan informasi dan dokumen sudah benar sebelum mengirim permohonan melalui SIPPLING.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- DOKUMENTASI --}}
<section class="section home-documentation">
    <div class="container">
        <div class="heading">
            <div class="section-label">
                <span></span>
                DOKUMENTASI KEGIATAN
            </div>
            <h2>
                Kegiatan DLH 
                <span>Kota Tegal</span>
            </h2>
            <p>
                Lihat berbagai kegiatan Dinas Lingkungan Hidup Kota Tegal dalam menjaga dan melestarikan lingkungan.
            </p>
        </div>

        <div class="documentation-grid">
            @forelse($galeris->take(3) as $galery)
                <article class="documentation-card">
                    <div class="documentation-image">
                        <img src="{{ asset('storage/' . $galery->foto) }}" alt="{{ $galery->nama_kegiatan }}">
                    </div>
                    <div class="documentation-content">
                        <h3>{{ $galery->nama_kegiatan }}</h3>
                    </div>
                </article>
            @empty
                <div class="documentation-empty">
                    <i class="fa-regular fa-images"></i>
                    <p>Dokumentasi kegiatan belum tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection