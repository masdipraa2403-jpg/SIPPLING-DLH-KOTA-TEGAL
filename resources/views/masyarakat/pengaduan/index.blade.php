@extends('layouts.frontend')
@section('title', 'Pengaduan Saya')

@section('content')
    <div class="frontend-report-header"></div>

    <section class="judul-halaman">
        <div class="container">
            <div class="subtitle">Masyarakat</div>
            <h1>Pengajuan <span>Saya</span></h1>
            <div class="garis">
                <span></span>
            </div>
            <p>Pantau setiap pengaduan dan permohonan layanan yang Anda kirim serta lihat tindak lanjutnya.</p>
        </div>
    </section>

    
    <div class="customer-page">
        <div class="customer-main">
            <div class="customer-container">

                {{-- NOTIFIKASI SUKSES --}}
                @if(session('success'))
                    <div class="flash-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @php
                    $jenisAktif = request('jenis', 'pengaduan');

                    if (!in_array($jenisAktif, ['pengaduan', 'permohonan'])) {
                        $jenisAktif = 'pengaduan';
                    }

                    // Mengambil data untuk menghitung ringkasan status
                    $base = $pengaduans instanceof \Illuminate\Pagination\LengthAwarePaginator
                        ? $pengaduans->getCollection()
                        : collect($pengaduans);

                    $counts = [
                        'diajukan' => 0,
                        'menunggu' => 0,
                        'menunggu_penanganan' => 0,
                        'diproses' => 0,
                        'selesai' => 0,
                        'ditolak' => 0,
                    ];

                    foreach ($base as $item) {
                        if (isset($counts[$item->status])) {
                            $counts[$item->status]++;
                        }
                    }
                @endphp

                <div class="customer-layout">

                    {{-- SIDEBAR RINGKASAN --}}
                    <aside class="customer-sidebar">

                        <div class="customer-sidebar-title">
                            <h2>Ringkasan</h2>
                        </div>

                        <div class="customer-summary">

                            <div class="summary-card summary-ditolak">
                                <div class="summary-content">
                                    <span>Diajukan</span>
                                    <strong>{{ $counts['diajukan'] }}</strong>
                                </div>
                            </div>

                            <div class="summary-card summary-menunggu">
                                <div class="summary-content">
                                    <span>Menunggu Penanganan</span>
                                    <strong>
                                        {{ $counts['menunggu'] + $counts['menunggu_penanganan'] }}
                                    </strong>
                                </div>
                            </div>

                            <div class="summary-card summary-diproses">
                                <div class="summary-content">
                                    <span>Diproses</span>
                                    <strong>{{ $counts['diproses'] }}</strong>
                                </div>
                            </div>

                            <div class="summary-card summary-selesai">
                                <div class="summary-content">
                                    <span>Selesai</span>
                                    <strong>{{ $counts['selesai'] }}</strong>
                                </div>
                            </div>

                            <div class="summary-card summary-ditolak">
                                <div class="summary-content">
                                    <span>Ditolak</span>
                                    <strong>{{ $counts['ditolak'] }}</strong>
                                </div>
                            </div>

                        </div>
                    </aside>

                    {{-- KONTEN UTAMA --}}
                    <main class="customer-content">

                        {{-- MENU PENGADUAN DAN PERMOHONAN --}}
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

                        {{-- DAFTAR PENGAJUAN --}}
                        <div class="pengaduan-list">

                            @forelse($pengaduans as $item)

                                @php
                                    $statusKey = strtolower($item->status);
                                    $jenis = $item->jenis_pengajuan ?? 'pengaduan';
                                    $isPermohonan = $jenis === 'permohonan';

                                    // Decode kolom file yang berisi JSON
                                    $daftarFile = is_array($item->file)
                                        ? $item->file
                                        : json_decode($item->file ?? '', true);

                                    // Ambil file wajib pertama sesuai jenis pengajuan
                                    if (is_array($daftarFile)) {
                                        $fileUtama = data_get(
                                            $daftarFile,
                                            $isPermohonan
                                                ? 'dokumen_persyaratan.0'
                                                : 'bukti_pengaduan.0'
                                        );
                                    } else {
                                        // Kompatibilitas jika masih ada data lama berupa satu path file
                                        $fileUtama = $item->file;
                                    }

                                    $urlFile = $fileUtama
                                        ? asset('storage/' . $fileUtama)
                                        : null;

                                    $ekstensi = $fileUtama
                                        ? strtolower(pathinfo($fileUtama, PATHINFO_EXTENSION))
                                        : '';

                                    $namaFile = $fileUtama
                                        ? basename($fileUtama)
                                        : null;

                                    $isGambar = in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp']);
                                    $isPdf = $ekstensi === 'pdf';
                                @endphp

                                {{-- FILTER SESUAI MENU AKTIF --}}
                                @if($jenis === $jenisAktif)

                                    <article class="pengaduan-card">
                                        {{-- TANGGAL DAN KODE PENGAJUAN --}}
                                        <div class="pengaduan-date">
                                            <div class="date-info">
                                                <i class="fa-regular fa-calendar"></i>
                                                <span>Dikirim {{ $item->created_at->translatedFormat('d F Y, H:i') }}</span>
                                            </div>

                                            <div class="kode-pengajuan">
                                                <span>{{ $item->kode_pengajuan }}</span>
                                            </div>
                                        </div>

                                        {{-- JUDUL --}}
                                        <div class="pengaduan-heading">
                                            <div class="pengaduan-title-wrapper">
                                                <h2 class="pengaduan-title">
                                                    {{ $item->judul }}
                                                </h2>
                                            </div>
                                        </div>

                                        {{-- FILE WAJIB PERTAMA --}}
                                        <div class="pengaduan-proof">

                                            @if($fileUtama && $isGambar)

                                                {{-- TAMPILKAN GAMBAR --}}
                                                <div class="pengaduan-proof-image">
                                                    <img
                                                        src="{{ $urlFile }}"
                                                        alt="Bukti {{ $item->judul }}"
                                                        loading="lazy"
                                                    >
                                                </div>

                                            @elseif($fileUtama && $isPdf)

                                                {{-- TAMPILKAN IKON PDF DAN NAMA FILE --}}
                                                <div class="pengaduan-proof-empty pdf-preview">
                                                    <i class="fa-solid fa-file-pdf pdf-icon"></i>

                                                    <a
                                                        href="{{ $urlFile }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                    >
                                                    </a>
                                                </div>

                                            @elseif($fileUtama)

                                                {{-- FILE DENGAN FORMAT LAIN --}}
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

                                                {{-- BELUM ADA FILE WAJIB --}}
                                                <div class="pengaduan-proof-empty">
                                                    <i class="fa-regular fa-file"></i>

                                                    <span>
                                                        Tidak ada file wajib yang tersedia.
                                                    </span>
                                                </div>

                                            @endif

                                        </div>

                                        {{-- BAGIAN BAWAH KARTU --}}
                                        <div class="pengaduan-card-bottom">

                                            {{-- STATUS --}}
                                            <span class="status-badge status-{{ $statusKey }}">
                                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                            </span>

                                            {{-- TOMBOL DETAIL --}}
                                            <a
                                                class="customer-btn primary"
                                                href="{{ route('masyarakat.pengaduan.show', $item->id) }}"
                                            >
                                                <i class="fa-solid fa-eye"></i>
                                                Detail
                                            </a>

                                        </div>

                                    </article>

                                @endif

                            @empty

                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fa-regular {{ $jenisAktif === 'permohonan' ? 'fa-file-pdf' : 'fa-file-lines' }}"></i>
                                    </div>

                                    <h3>
                                        Belum ada {{ $jenisAktif === 'permohonan' ? 'permohonan' : 'pengaduan' }}
                                    </h3>

                                    <p>
                                        Data {{ $jenisAktif === 'permohonan' ? 'permohonan layanan' : 'pengaduan lingkungan' }}
                                        belum tersedia di akun Anda.
                                    </p>

                                    <a
                                        class="customer-btn primary"
                                        href="{{ route('masyarakat.pengaduan.create') }}"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                        Buat Pengajuan
                                    </a>
                                </div>


                            @endforelse

                        </div>

                        {{-- PAGINATION --}}
                        @if(method_exists($pengaduans, 'links'))
                            <div class="pagination-wrap">
                                {{ $pengaduans->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        @endif

                    </main>

                </div>

            </div>
        </div>
    </div>

@endsection