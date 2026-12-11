@extends('layouts.frontend')
@section('title', 'Detail pengaduan')

@section('content')
    <div class="frontend-report-header"></div>

    <div class="customer-main">
        <div class="customer-container">
            <div class="detail-shell">
                <div class="detail-content">

                    <a class="detail-back"
                       href="{{ route('petugas.pengaduan.index') }}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali ke pengaduan Saya
                    </a>

                    <div class="detail-head">
                        <div>
                            <h1>{{ $pengaduan->judul }}</h1>
                        </div>

                        <p>
                            Dikirim
                            {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}
                        </p>
                    </div>

                    <div class="detail-grid">
                        <div>
                            {{-- Informasi pengajuan --}}
                            <section class="detail-section">
                                <h3>
                                    <i class="bi bi-file-earmark-text-fill"></i>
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
                            <section class="detail-section"
                                     style="margin-top:18px">
                                <h3>
                                    <i class="bi bi-clock-fill"></i>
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
                                                <span>Berita Acara belum tersedia</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if($pengaduan->penanganan->count())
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

                                                    {{-- Bukti hasil penanganan --}}
                                                    @if($item->file_hasil)
                                                        @php
                                                            $ekstensiHasil = strtolower(
                                                                pathinfo(
                                                                    $item->file_hasil,
                                                                    PATHINFO_EXTENSION
                                                                )
                                                            );

                                                            $formatGambarHasil = in_array(
                                                                $ekstensiHasil,
                                                                ['jpg', 'jpeg', 'png', 'webp'],
                                                                true
                                                            );
                                                        @endphp

                                                        @if($ekstensiHasil === 'pdf')
                                                            <a
                                                                href="{{ asset('storage/' . $item->file_hasil) }}"
                                                                target="_blank"
                                                                rel="noopener"
                                                                class="timeline-proof"
                                                            >
                                                                <i class="fa-solid fa-file-pdf"></i>
                                                                Buka Bukti PDF
                                                            </a>

                                                        @elseif($formatGambarHasil)
                                                            <a
                                                                href="{{ asset('storage/' . $item->file_hasil) }}"
                                                                target="_blank"
                                                                rel="noopener"
                                                                class="timeline-proof"
                                                            >
                                                                <i class="fa-solid fa-image"></i>
                                                                Lihat Bukti Penanganan
                                                            </a>

                                                        @else
                                                            <a
                                                                href="{{ asset('storage/' . $item->file_hasil) }}"
                                                                target="_blank"
                                                                rel="noopener"
                                                                class="timeline-proof"
                                                            >
                                                                <i class="fa-solid fa-paperclip"></i>
                                                                Buka Berkas Bukti
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state"
                                         style="padding:30px 18px;box-shadow:none">
                                        <div class="empty-icon">
                                            <i class="bi bi-hourglass-split"></i>
                                        </div>

                                        <h3 style="font-size:16px">
                                            Belum ada tindak lanjut
                                        </h3>

                                        <p>
                                            Pengajuan sudah tersimpan. Petugas dapat
                                            memeriksa dan menindaklanjuti pengajuan ini.
                                        </p>
                                    </div>
                                @endif
                            </section>
                        </div>

                        {{-- Form penanganan --}}
                        <aside>
                            @if(in_array(
                                $pengaduan->status,
                                ['menunggu_penanganan', 'diproses'],
                                true
                            ))
                                <section class="detail-section">
                                    <h3>
                                        <i class="bi bi-send-fill"></i>
                                        Kirim Bukti Penanganan
                                    </h3>

                                    <form
                                        action="{{ route('petugas.pengaduan.bukti', $pengaduan) }}"
                                        method="POST"
                                        enctype="multipart/form-data"
                                    >
                                        @csrf

                                        <div class="form-group">
                                            <label for="status">
                                                Status Penanganan
                                            </label>

                                            <select
                                                id="status"
                                                name="status"
                                                class="detail-form-control @error('status') is-invalid @enderror"
                                                required
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    {{ old('status') ? '' : 'selected' }}
                                                >
                                                    -- Pilih status --
                                                </option>

                                                <option
                                                    value="diproses"
                                                    {{ old('status') === 'diproses' ? 'selected' : '' }}
                                                >
                                                    Diproses
                                                </option>

                                                <option
                                                    value="selesai"
                                                    {{ old('status') === 'selesai' ? 'selected' : '' }}
                                                >
                                                    Selesai
                                                </option>
                                            </select>

                                            @error('status')
                                                <div class="form-error">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="file_hasil">
                                                Bukti Penanganan
                                            </label>

                                            <label
                                                for="file_hasil"
                                                class="detail-upload-box"
                                            >
                                                <div class="detail-upload-icon">
                                                    <i class="fa-solid fa-file-arrow-up"></i>
                                                </div>

                                                <div class="detail-upload-title">
                                                    Upload bukti penanganan
                                                </div>

                                                <div class="detail-upload-format">
                                                    JPG, JPEG, PNG, WEBP, atau PDF
                                                </div>

                                                <div class="detail-upload-size">
                                                    Maksimal 10 MB
                                                </div>
                                            </label>

                                            <input
                                                type="file"
                                                id="file_hasil"
                                                name="file_hasil"
                                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                hidden
                                                required
                                            >

                                            @error('file_hasil')
                                                <div class="form-error">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                            <div
                                                id="detail-image-preview"
                                                class="file-preview"
                                                aria-live="polite"
                                                style="display:none;"
                                            ></div>
                                        </div>

                                        {{-- BERITA ACARA --}}
                                        <div
                                            class="form-group"
                                            id="berita-acara-wrapper"
                                            style="{{ old('status') === 'selesai' ? '' : 'display:none;' }}"
                                        >
                                            <label for="berita_acara">
                                                Berita Acara
                                                <span style="color: red;">*</span>
                                            </label>

                                            <label
                                                for="berita_acara"
                                                class="detail-upload-box"
                                            >
                                                <div class="detail-upload-icon">
                                                    <i class="fa-solid fa-file-pdf"></i>
                                                </div>

                                                <div class="detail-upload-title">
                                                    Upload berita acara penyelesaian
                                                </div>

                                                <div class="detail-upload-format">
                                                    Dokumen PDF
                                                </div>

                                                <div class="detail-upload-size">
                                                    Maksimal 10 MB
                                                </div>
                                            </label>

                                            <input
                                                type="file"
                                                id="berita_acara"
                                                name="berita_acara"
                                                accept=".pdf,application/pdf"
                                                hidden
                                                {{ old('status') === 'selesai' ? 'required' : '' }}
                                            >

                                            @error('berita_acara')
                                                <div class="form-error">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                            <div
                                                id="berita-acara-preview"
                                                class="file-preview"
                                                aria-live="polite"
                                                style="display:none;"
                                            ></div>
                                        </div>

                                        <div class="form-group">
                                            <label for="catatan">
                                                Catatan Penanganan
                                            </label>

                                            <textarea
                                                id="catatan"
                                                name="catatan"
                                                rows="5"
                                                maxlength="5000"
                                                class="detail-form-control @error('catatan') is-invalid @enderror"
                                                placeholder="Tuliskan hasil penanganan pengajuan..."
                                                required
                                            >{{ old('catatan') }}</textarea>

                                            @error('catatan')
                                                <div class="form-error">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <button
                                            type="submit"
                                            class="detail-submit-btn"
                                            id="btn-kirim-bukti"
                                        >
                                            <i class="fa-solid fa-paper-plane"></i>
                                            Kirim Bukti Penanganan
                                        </button>
                                    </form>
                                </section>
                            @else
                                <section class="detail-section">
                                    <h3>
                                        <i class="fa-solid fa-circle-check"></i>
                                        Penanganan Selesai
                                    </h3>

                                    <div class="status-guide">
                                        <p style="font-size:11px;line-height:1.7;color:#fff;margin:0">
                                            Bukti penanganan telah dikirim.
                                            Pengajuan ini sudah berstatus selesai
                                            dan masuk ke riwayat pengajuan.
                                        </p>
                                    </div>
                                </section>
                            @endif

                            <section class="detail-section"
                                     style="margin-top:18px">
                                <h3>
                                    <i class="fa-solid fa-circle-info"></i>
                                    Catatan
                                </h3>

                                <div class="status-guide">
                                    <p style="font-size:11px;line-height:1.7;color:#fff;margin:0">
                                        Pastikan bukti penanganan dan catatan yang
                                        dikirim sudah sesuai dengan tindakan
                                        yang telah dilakukan.
                                    </p>
                                </div>
                            </section>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="confirm-overlay" id="confirmOverlay">
        <div
            class="confirm-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="confirmTitle"
            aria-describedby="confirmMessage"
        >
            <div class="confirm-icon">
                <i class="fa-solid fa-file-circle-check"></i>
            </div>

            <h3 class="confirm-title" id="confirmTitle">
                Kirim Bukti Penanganan?
            </h3>

            <p class="confirm-message" id="confirmMessage">
                Apakah Anda yakin ingin mengirim bukti penanganan?
                Pastikan file yang diunggah sudah benar.
            </p>

            <div class="confirm-actions">
                <button
                    type="button"
                    class="confirm-btn confirm-btn-cancel"
                    id="btn-batal-kirim"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="confirm-btn confirm-btn-submit"
                    id="btn-konfirmasi-kirim"
                >
                    Ya, Kirim
                </button>
            </div>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('status');
    const beritaAcaraWrapper = document.getElementById(
        'berita-acara-wrapper'
    );
    const beritaAcaraInput = document.getElementById('berita_acara');
    const beritaAcaraPreview = document.getElementById(
        'berita-acara-preview'
    );

    // Pastikan semua elemen tersedia.
    if (
        !statusSelect ||
        !beritaAcaraWrapper ||
        !beritaAcaraInput ||
        !beritaAcaraPreview
    ) {
        return;
    }

    // =====================================================
    // TAMPILKAN / SEMBUNYIKAN BERITA ACARA
    // =====================================================
    function updateBeritaAcara() {
        const isSelesai = statusSelect.value === 'selesai';

        beritaAcaraWrapper.style.display = isSelesai ? '' : 'none';
        beritaAcaraInput.required = isSelesai;

        if (!isSelesai) {
            beritaAcaraInput.value = '';
            beritaAcaraPreview.replaceChildren();
            beritaAcaraPreview.style.display = 'none';
        }
    }

    // =====================================================
    // PREVIEW BERITA ACARA
    // Mengikuti struktur preview file_hasil
    // =====================================================
    function renderBeritaAcaraPreview() {
        beritaAcaraPreview.replaceChildren();
        beritaAcaraPreview.style.display = 'none';

        const file = beritaAcaraInput.files &&
            beritaAcaraInput.files[0];

        if (!file) return;

        // Validasi format PDF.
        if (
            file.type !== 'application/pdf' &&
            !file.name.toLowerCase().endsWith('.pdf')
        ) {
            alert('Berita Acara harus berupa file PDF.');
            beritaAcaraInput.value = '';
            return;
        }

        // Validasi ukuran maksimal 10 MB.
        if (file.size > 10 * 1024 * 1024) {
            alert('Ukuran Berita Acara maksimal 10 MB.');
            beritaAcaraInput.value = '';
            return;
        }

        // Wadah utama, sama seperti file_hasil.
        const item = document.createElement('div');
        item.className = 'selected-file';

        // Kotak thumbnail PDF.
        const thumb = document.createElement('div');
        thumb.className = 'selected-file-thumb';

        const icon = document.createElement('i');
        icon.className = 'fa-solid fa-file-pdf';
        icon.style.cssText =
            'display:grid;place-items:center;width:100%;height:100%;' +
            'font-size:24px;color:#dc2626;';

        thumb.appendChild(icon);

        // Informasi nama dan ukuran file.
        const info = document.createElement('div');
        info.className = 'selected-file-info';

        const name = document.createElement('strong');
        name.textContent = file.name;
        name.title = file.name;

        const size = document.createElement('span');
        size.textContent =
            (file.size / 1024 / 1024).toFixed(2) + ' MB';

        info.append(name, size);

        // Tombol hapus, sama seperti file_hasil.
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'remove-file';
        remove.setAttribute(
            'aria-label',
            'Hapus file ' + file.name
        );
        remove.title = 'Hapus file';

        const removeIcon = document.createElement('i');
        removeIcon.className = 'fa-solid fa-xmark';

        remove.appendChild(removeIcon);

        remove.addEventListener('click', function () {
            beritaAcaraInput.value = '';
            renderBeritaAcaraPreview();
        });

        // Gabungkan elemen preview.
        item.append(thumb, info, remove);
        beritaAcaraPreview.appendChild(item);

        // Ikuti perilaku preview file_hasil.
        beritaAcaraPreview.style.display = 'flex';
    }

    // =====================================================
    // EVENT LISTENER
    // =====================================================
    statusSelect.addEventListener('change', updateBeritaAcara);

    beritaAcaraInput.addEventListener(
        'change',
        renderBeritaAcaraPreview
    );

    // Inisialisasi awal.
    updateBeritaAcara();

    if (beritaAcaraInput.files.length > 0) {
        renderBeritaAcaraPreview();
    }
});
</script>
@endsection