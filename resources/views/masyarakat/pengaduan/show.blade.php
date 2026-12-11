@extends('layouts.frontend')

@section('title', 'Detail Pengajuan')

@section('content')
    <div class="frontend-report-header"></div>
    <div class="customer-main">
        <div class="customer-container">
            <div class="detail-shell">
                @if(session('success'))
                    <section class="detail-success">
                        <div class="detail-success-row">
                            <div class="detail-success-icon">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h3>Pengajuan berhasil dikirim</h3>
                                <p>{{ session('success') }}</p>
                            </div>
                        </div>

                        @if(!empty($pengaduan->nomor_pengaduan))
                            <div class="detail-success-number">
                                <span>Nomor pengajuan Anda</span>
                                <strong>{{ $pengaduan->nomor_pengaduan }}</strong>
                            </div>
                        @endif
                    </section>
                @endif

                <div class="detail-content">
                    <a class="detail-back" href="{{ route('masyarakat.pengaduan.index') }}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali ke Pengaduan Saya
                    </a>

                    <div class="detail-head">
                        <div>
                            <h1>{{ $pengaduan->judul }}</h1>
                        </div>
                        <p>Dikirim {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}</p>
                    </div>

                    <div class="detail-grid">
                        <div>
                            <section class="detail-section">
                                <h3>
                                    <i class="fa-regular fa-file-lines"></i>
                                    Informasi Pengajuan
                                </h3>

                                <div class="info-list">
                                    <div class="info-row">
                                        <div class="info-label">Kode Pengajuan</div>
                                        <div class="info-value">
                                            {{ $pengaduan->kode_pengajuan ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="info-row">
                                        <div class="info-label">Jenis Pengajuan</div>
                                        <div class="info-value">
                                            {{ $pengaduan->jenis_pengajuan === 'permohonan'
                                                ? 'Permohonan Layanan'
                                                : 'Pengaduan Lingkungan' }}
                                        </div>
                                    </div>

                                    <div class="info-row">
                                        <div class="info-label">Status</div>
                                        <div class="status-badge status-{{ strtolower($pengaduan->status) }} detail-status">
                                            {{ ucfirst(str_replace('_', ' ', $pengaduan->status)) }}
                                        </div>
                                    </div>

                                    @if ($pengaduan->status === 'ditolak' && $pengaduan->alasan_penolakan)
                                    <div class="alasan">
                                        <div class="alasan-penolakan-box">
                                            <div class="alasan-penolakan-header">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                                <span>Alasan Penolakan</span>
                                            </div>

                                            <div class="alasan-penolakan-content">
                                                {{ $pengaduan->alasan_penolakan }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="info-row">
                                        <div class="info-label">Layanan</div>
                                        <div class="info-value">
                                            {{ $pengaduan->kategori?->nama_layanan ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="info-row">
                                        <div class="info-label">Bidang tujuan</div>
                                        <div class="info-value">
                                            {{ $pengaduan->bidang?->nama_bidang ?? 'Belum ditentukan' }}
                                        </div>
                                    </div>

                                    <div class="info-row">
                                        <div class="info-label">Lokasi</div>
                                        <div class="info-value">
                                            {{ $pengaduan->lokasi ?: '-' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="evidence">
                                    <div class="info-label" style="margin-bottom:8px">
                                        Keterangan
                                    </div>
                                    <div class="description">
                                        {!! nl2br(e($pengaduan->deskripsi)) !!}
                                    </div>
                                </div>

                                {{-- DAFTAR BERKAS PENGAJUAN --}}
                                @php
                                    $berkas = is_array($pengaduan->file)
                                        ? $pengaduan->file
                                        : json_decode($pengaduan->file ?? '', true);

                                    $berkas = is_array($berkas) ? $berkas : [];

                                    $isPermohonan = $pengaduan->jenis_pengajuan === 'permohonan';

                                    // Berkas wajib dan berkas opsional
                                    $berkasWajib = $isPermohonan
                                        ? ($berkas['dokumen_persyaratan'] ?? [])
                                        : ($berkas['bukti_pengaduan'] ?? []);

                                    $berkasOpsional = $isPermohonan
                                        ? ($berkas['dokumen_pendukung'] ?? [])
                                        : ($berkas['surat_pendukung'] ?? []);

                                    // Pastikan data berupa array
                                    $berkasWajib = is_array($berkasWajib) ? $berkasWajib : [];
                                    $berkasOpsional = is_array($berkasOpsional) ? $berkasOpsional : [];
                                @endphp

                                {{-- BERKAS WAJIB --}}
                                @if(count($berkasWajib) > 0)
                                    <div class="evidence">
                                        <div class="info-label" style="margin-bottom: 12px">
                                            {{ $isPermohonan ? 'Dokumen Persyaratan' : 'Bukti Pengaduan' }}
                                        </div>

                                        <div class="evidence-files">
                                            @foreach($berkasWajib as $path)
                                                @php
                                                    $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                    $urlBerkas = asset('storage/' . $path);
                                                    $namaBerkas = basename($path);

                                                    $isGambar = in_array($ekstensi, [
                                                        'jpg', 'jpeg', 'png', 'webp'
                                                    ]);

                                                    $isPdf = $ekstensi === 'pdf';
                                                @endphp

                                                <div class="evidence-file">
                                                    @if($isGambar)
                                                        {{-- TAMPILKAN GAMBAR TANPA NAMA FILE --}}
                                                        <a
                                                            href="{{ $urlBerkas }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="evidence-image"
                                                            title="Lihat gambar"
                                                        >
                                                            <img
                                                                src="{{ $urlBerkas }}"
                                                                alt="Bukti pengajuan"
                                                                loading="lazy"
                                                            >
                                                        </a>

                                                    @elseif($isPdf)
                                                        {{-- TAMPILKAN IKON PDF TANPA NAMA FILE --}}
                                                        <a
                                                            href="{{ $urlBerkas }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="evidence-pdf"
                                                            title="Lihat dokumen PDF"
                                                        >
                                                            <i class="fa-solid fa-file-pdf"></i>
                                                        </a>

                                                    @else
                                                        {{-- FILE LAIN TANPA NAMA FILE --}}
                                                        <a
                                                            href="{{ $urlBerkas }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="evidence-pdf"
                                                            title="Buka berkas"
                                                        >
                                                            <i class="fa-solid fa-file"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- BERKAS OPSIONAL: HANYA TAMPIL JIKA DIUNGGAH --}}
                                @if(count($berkasOpsional) > 0)
                                    <div class="evidence">
                                        <div class="info-label" style="margin-bottom: 12px">
                                            {{ $isPermohonan ? 'Dokumen Pendukung' : 'Surat Pengantar' }}
                                        </div>

                                        <div class="evidence-files">
                                            @foreach($berkasOpsional as $path)
                                                @php
                                                    $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                                    $urlBerkas = asset('storage/' . $path);

                                                    $isGambar = in_array($ekstensi, [
                                                        'jpg', 'jpeg', 'png', 'webp'
                                                    ]);

                                                    $isPdf = $ekstensi === 'pdf';
                                                @endphp

                                                <div class="evidence-file">
                                                    @if($isGambar)
                                                        <a
                                                            href="{{ $urlBerkas }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="evidence-image"
                                                        >
                                                            <img
                                                                src="{{ $urlBerkas }}"
                                                                loading="lazy"
                                                            >
                                                        </a>

                                                    @elseif($isPdf)
                                                        <a
                                                            href="{{ $urlBerkas }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="evidence-pdf"
                                                            title="Lihat PDF"
                                                        >
                                                            <i class="fa-solid fa-file-pdf"></i>
                                                        </a>

                                                    @else
                                                        <a
                                                            href="{{ $urlBerkas }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="evidence-pdf"
                                                            title="Buka Berkas"
                                                        >
                                                            <i class="fa-solid fa-file"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </section>

                            {{-- Riwayat tindak lanjut --}}
                            <section class="detail-section" style="margin-top:18px">
                                <h3>
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    Riwayat Tindak Lanjut
                                </h3>

                                <div class="info-list">
                                    <div class="info-row">
                                        <div class="info-label">Berita Acara</div>

                                        <div class="info-value">
                                            @php
                                                $penangananSelesai = $pengaduan->penanganan
                                                    ->whereNotNull('berita_acara')
                                                    ->last();
                                            @endphp

                                            @if ($pengaduan->status === 'selesai' && $penangananSelesai)
                                                <a
                                                    href="{{ asset('storage/' . $penangananSelesai->berita_acara) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="btn btn-berita"
                                                >
                                                    <i class="fa-solid fa-file-pdf"></i>
                                                    Lihat Berita Acara
                                                </a>
                                            @else
                                                <span>-</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($pengaduan->penanganan && $pengaduan->penanganan->count())
                                    <div class="timeline">
                                        @foreach($pengaduan->penanganan as $item)
                                            <div class="timeline-item">
                                                <div class="timeline-dot"></div>

                                                <div class="timeline-card">
                                                    <div class="timeline-date">
                                                        <i class="bi bi-calendar-fill"></i>
                                                        {{ $item->created_at->translatedFormat('d F Y, H:i') }}
                                                    </div>

                                                    <div class="timeline-note">
                                                        <div class="timeline-note-title">
                                                            <i class="bi bi-chat-text-fill"></i>
                                                            Catatan Penanganan
                                                        </div>

                                                        <p>
                                                            {{ $item->catatan ?: 'Tidak ada catatan penanganan.' }}
                                                        </p>
                                                    </div>

                                                    @if($item->file_hasil)
                                                        @php
                                                            $ekstensiHasil = strtolower(
                                                                pathinfo($item->file_hasil, PATHINFO_EXTENSION)
                                                            );
                                                        @endphp

                                                        <a
                                                            href="{{ asset('storage/' . $item->file_hasil) }}"
                                                            target="_blank"
                                                            rel="noopener"
                                                            class="timeline-proof"
                                                        >
                                                            <i class="fa-solid {{ $ekstensiHasil === 'pdf'
                                                                ? 'fa-file-pdf'
                                                                : 'fa-paperclip' }}"></i>

                                                            {{ $ekstensiHasil === 'pdf'
                                                                ? 'Buka Bukti Penanganan (PDF)'
                                                                : 'Lihat Bukti Penanganan' }}
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state" style="padding:30px 18px;box-shadow:none">
                                        <div class="empty-icon">
                                            <i class="fa-regular fa-hourglass"></i>
                                        </div>

                                        <h3 style="font-size:16px">
                                            Belum ada tindak lanjut
                                        </h3>

                                        <p>
                                            Pengajuan Anda sudah tersimpan. Petugas akan memeriksa
                                            dan menindaklanjuti pengajuan ini.
                                        </p>
                                    </div>
                                @endif
                            </section>
                        </div>

                        <aside>
                            <section class="detail-section">
                                <h3>
                                    <i class="fa-solid fa-route"></i>
                                    Perjalanan Pengajuan
                                </h3>

                                @php
                                    $statusOrder = [
                                        'diajukan',
                                        'menunggu_penanganan',
                                        'diproses',
                                        'selesai'
                                    ];

                                    $current = array_search($pengaduan->status, $statusOrder, true);
                                    $current = $current === false ? -1 : $current;
                                @endphp

                                <div class="status-guide">
                                    <h4>Status pengajuan</h4>

                                    <div class="status-steps">
                                        <div class="status-step {{ $current >= 0 && $pengaduan->status !== 'ditolak' ? 'active' : '' }}">
                                            <span class="dot">
                                                <i class="fa-solid fa-paper-plane"></i>
                                            </span>
                                            <span>Diajukan · Pengajuan telah dikirim</span>
                                        </div>

                                        <div class="status-step {{ in_array($pengaduan->status, ['menunggu_penanganan', 'diproses', 'selesai'], true) ? 'active' : '' }}">
                                            <span class="dot">
                                                <i class="fa-solid fa-clock"></i>
                                            </span>
                                            <span>Menunggu Penanganan · Pengajuan sedang ditinjau</span>
                                        </div>

                                        <div class="status-step {{ in_array($pengaduan->status, ['diproses', 'selesai'], true) ? 'active' : '' }}">
                                            <span class="dot">
                                                <i class="fa-solid fa-spinner"></i>
                                            </span>
                                            <span>Diproses · Sedang ditangani petugas</span>
                                        </div>

                                        <div class="status-step {{ $pengaduan->status === 'selesai' ? 'active' : '' }}">
                                            <span class="dot">
                                                <i class="fa-solid fa-check"></i>
                                            </span>
                                            <span>Selesai · Penanganan selesai</span>
                                        </div>

                                        @if($pengaduan->status === 'ditolak')
                                            <div class="status-step active">
                                                <span class="dot">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </span>
                                                <span>Ditolak · Pengajuan tidak dapat ditindaklanjuti</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </section>

                            <section class="detail-section" style="margin-top:18px">
                                <h3>
                                    <i class="fa-solid fa-circle-info"></i>
                                    Catatan
                                </h3>

                                <div class="status-guide">
                                    <p style="font-size:11px;line-height:1.7;color:#fff;margin:0">
                                        Pantau status pengajuan ini secara berkala untuk mengetahui
                                        perkembangan penanganannya.
                                    </p>
                                </div>
                            </section>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection