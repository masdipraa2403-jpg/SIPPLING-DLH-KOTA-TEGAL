@extends('layouts.frontend')
@section('title', 'Buat Pengajuan - SIPLING')

@section('content')
    <div class="frontend-report-header"></div>

    <section class="judul-halaman">
        <div class="container">
            <div class="subtitle">Pengaduan & Permohonan</div>
            <h1>Sampaikan Pengajuan <span>Anda</span></h1>
            <div class="garis">
                <span></span>
            </div>
            <p>Sampaikan pengaduan permasalahan lingkungan atau permohonan layanan kepada Dinas Lingkungan Hidup Kota Tegal melalui SIPLING.</p>
        </div>
    </section>

    

<section class="pengaduan-form-section">
    <div class="pengaduan-container">
        <div class="pengaduan-layout">

            {{-- SIDEBAR --}}
            <aside class="pengaduan-sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-heading">
                        <span>PROSES PENGAJUAN</span>
                        <h2>Lengkapi tiga bagian utama</h2>
                    </div>

                    <div class="form-step completed" data-step="1">
                        <div class="step-number">01</div>
                        <div class="step-content">
                            <strong>Data Pelapor</strong>
                            <span>Otomatis dari akun Anda</span>
                        </div>
                    </div>

                    <div class="form-step active" data-step="2">
                        <div class="step-number">02</div>
                        <div class="step-content">
                            <strong>Detail Pengajuan</strong>
                            <span>Kategori dan informasi pengajuan</span>
                        </div>
                    </div>

                    {{-- STATUS LANGKAH UNGGAHAN --}}
                    <div class="form-step" id="stepBukti" data-step="3">
                        <div class="step-number">03</div>
                        <div class="step-content">
                            <strong id="sidebarBuktiTitle">Bukti Pengaduan</strong>
                            <span id="sidebarBuktiText">
                                Unggah foto atau PDF bukti pengaduan
                            </span>
                        </div>
                    </div>

                    <div class="sidebar-help">
                        <div class="sidebar-help-icon">
                            <i class="fa-regular fa-circle-question"></i>
                        </div>
                        <div>
                            <strong>Pastikan data sudah benar</strong>
                            <span>
                                Informasi lengkap dan dokumen yang relevan
                                membantu petugas memproses pengajuan Anda.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="hero-account-card">
                    <div class="tips-card">
                        <span class="section-mini-label">SEBELUM MENGIRIM</span>
                        <h2>Periksa kembali pengajuan Anda</h2>
                        <p>
                            Lengkapi informasi sesuai jenis pengajuan agar
                            petugas dapat menindaklanjutinya.
                        </p>

                        <div class="tips-list">
                            <div class="tip-item">
                                <span class="tip-icon">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <span>Pilih jenis pengajuan yang sesuai.</span>
                            </div>

                            <div class="tip-item">
                                <span class="tip-icon">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <span>Pilih kategori layanan yang tepat.</span>
                            </div>

                            <div class="tip-item">
                                <span class="tip-icon">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <span id="tipsFileText">
                                    Sertakan bukti pengajuan yang relevan.
                                </span>
                            </div>

                            <div class="tip-item">
                                <span class="tip-icon">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                                <span>Periksa kembali sebelum dikirim.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- FORM UTAMA --}}
            <div class="pengaduan-form-card">
                <div class="form-card-header">
                    <div>
                        <span class="form-eyebrow">FORMULIR SIPLING</span>
                        <h2 id="formTitle">Mari sampaikan pengaduan Anda</h2>
                        <p>
                            Isi informasi dengan jelas. Data pelapor diambil
                            dari akun yang sedang login.
                        </p>
                    </div>

                    <div class="form-required">
                        <span>*</span> Wajib diisi
                    </div>
                </div>

                <form
                    action="{{ route('masyarakat.pengaduan.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="complaint-form"
                    id="complaintForm"
                >
                    @csrf

                    {{-- PESAN VALIDASI --}}
                    @if ($errors->any())
                        <div class="form-alert" role="alert">
                            <div class="form-alert-icon">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <div>
                                <strong>Pengajuan belum dapat dikirim.</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{-- DATA PELAPOR --}}
                    <section class="form-block">
                        <div class="form-block-heading">
                            <div class="heading-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <h3>Data Pelapor</h3>
                                <p>Data ini diambil dari akun SIPLING Anda.</p>
                            </div>
                        </div>

                        <div class="reporter-grid">
                            <div class="reporter-item">
                                <span>Nama lengkap</span>
                                <strong>{{ $user->nama }}</strong>
                            </div>
                            <div class="reporter-item">
                                <span>Email</span>
                                <strong>{{ $user->email }}</strong>
                            </div>
                            <div class="reporter-item">
                                <span>Nomor telepon</span>
                                <strong>
                                    {{ $user->no_hp ?: 'Belum diisi, silakan lengkapi profil!' }}
                                </strong>
                            </div>
                            <div class="reporter-item">
                                <span>Role</span>
                                <strong>{{ $user->role }}</strong>
                            </div>
                        </div>
                    </section>

                    <div class="form-divider"></div>

                    {{-- JENIS PENGAJUAN --}}
                    <section class="form-block">
                        <div class="form-block-heading">
                            <div class="heading-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div>
                                <h3>Jenis Pengajuan</h3>
                                <p>
                                    Pilih pengaduan lingkungan atau
                                    permohonan layanan.
                                </p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="field full">
                                <label for="jenis_pengajuan">
                                    Jenis Pengajuan <span>*</span>
                                </label>

                                <div class="input-wrapper select-wrapper">
                                    <i class="field-icon fa-solid fa-list-check"></i>
                                    <select id="jenis_pengajuan" name="jenis_pengajuan" required>
                                        <option value="" disabled
                                            @selected(old('jenis_pengajuan', '') === '')>
                                            === Pilih jenis pengajuan ===
                                        </option>

                                        <option value="pengaduan"
                                            @selected(old('jenis_pengajuan') === 'pengaduan')>
                                            Pengaduan Lingkungan
                                        </option>

                                        <option value="permohonan"
                                            @selected(old('jenis_pengajuan') === 'permohonan')>
                                            Permohonan Layanan
                                        </option>
                                    </select>
                                    <span class="select-arrow"></span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="form-divider"></div>

                    {{-- DETAIL PENGAJUAN --}}
                    <section class="form-block">
                        <div class="form-block-heading">
                            <div class="heading-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div>
                                <h3 id="detailTitle">Detail Pengaduan</h3>
                                <p id="detailDescription">
                                    Jelaskan permasalahan lingkungan yang terjadi.
                                </p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="field full">
                                <label for="kategori_id">
                                    Kategori Layanan <span>*</span>
                                </label>
                                <div class="input-wrapper select-wrapper">
                                    <i class="field-icon fa-solid fa-layer-group"></i>
                                    <select id="kategori_id" name="kategori_id" required>
                                        <option value="">=== Pilih layanan/kategori ===</option>
                                        @foreach ($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}"
                                                @selected(old('kategori_id') == $kategori->id)>
                                                {{ $kategori->nama_layanan }}
                                                @if ($kategori->bidang)
                                                    — {{ $kategori->bidang->nama_bidang }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="select-arrow"></span>
                                </div>
                            </div>

                            <div class="field full">
                                <label for="lokasi">Lokasi <span>*</span></label>
                                <div class="input-wrapper">
                                    <i class="field-icon fa-solid fa-location-dot"></i>
                                    <input
                                        type="text"
                                        id="lokasi"
                                        name="lokasi"
                                        value="{{ old('lokasi') }}"
                                        placeholder="Masukkan alamat atau lokasi terkait"
                                        autocomplete="street-address"
                                        maxlength="255"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="field full">
                                <label for="judul">Judul Pengajuan <span>*</span></label>
                                <div class="input-wrapper">
                                    <i class="field-icon fa-solid fa-heading"></i>
                                    <input
                                        type="text"
                                        id="judul"
                                        name="judul"
                                        value="{{ old('judul') }}"
                                        placeholder="Masukkan judul pengajuan"
                                        maxlength="255"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="field full">
                                <div class="label-row">
                                    <label for="deskripsi" id="deskripsiLabel">
                                        Keterangan Pengaduan <span>*</span>
                                    </label>
                                    <span id="charCount">0 / 5.000</span>
                                </div>
                                <div class="textarea-wrapper">
                                    <i class="field-icon fa-solid fa-align-left"></i>
                                    <textarea
                                        id="deskripsi"
                                        name="deskripsi"
                                        rows="8"
                                        maxlength="5000"
                                        placeholder="Jelaskan waktu kejadian, kondisi lingkungan, lokasi, dampak, dan informasi penting lainnya."
                                        required
                                    >{{ old('deskripsi') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="form-divider"></div>

                    {{-- UNGGAHAN PENGADUAN --}}
                    <section class="form-block" id="fotoSection">
                        <div class="form-block-heading">
                            <div class="heading-icon">
                                <i class="fa-solid fa-images"></i>
                            </div>
                            <div>
                                <h3>Bukti Pengaduan <span>*</span></h3>
                                <p>
                                    Unggah satu atau beberapa foto atau PDF
                                    yang menunjukkan permasalahan lingkungan.
                                </p>
                            </div>
                        </div>

                        <label for="file_pengaduan" class="upload-area">
                            <div class="upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <strong>Pilih foto atau PDF bukti pengaduan</strong>
                            <span>JPG, JPEG, PNG, atau PDF · maksimal 10 MB per berkas</span>
                            <small>
                                Minimal 1 dan maksimal 3 berkas.
                            </small>
                            <input
                                type="file"
                                id="file_pengaduan"
                                name="file_pengaduan[]"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                multiple
                                required
                            >
                        </label>

                        <div class="file-preview" id="filePengaduanPreview" aria-live="polite"></div>

                        {{-- SURAT PENDUKUNG OPSIONAL --}}
                        <div class="form-block-heading" style="margin-top: 28px;">
                            <div class="heading-icon">
                                <i class="fa-solid fa-file-circle-check"></i>
                            </div>
                            <div>
                                <h3>Surat Keterangan / Pengantar <span>(Opsional)</span></h3>
                                <p>
                                    Surat pengantar dari RT/RW, kelurahan,
                                    atau pihak terkait dianjurkan jika tersedia,
                                    tetapi tidak wajib.
                                </p>
                            </div>
                        </div>

                        <label for="surat_pendukung" class="upload-area">
                            <div class="upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <strong>Pilih surat pendukung jika tersedia</strong>
                            <span>PDF, JPG, JPEG, atau PNG · maksimal 10 MB</span>
                            <small>Unggah surat yang berkaitan dengan pengaduan.</small>
                            <input
                                type="file"
                                id="surat_pendukung"
                                name="surat_pendukung"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                            >
                        </label>

                        <div class="file-preview" id="suratPendukungPreview" aria-live="polite"></div>
                    </section>

                    {{-- UNGGAHAN PERMOHONAN --}}
                    <section class="form-block" id="suratSection" hidden>
                        <div class="form-block-heading">
                            <div class="heading-icon">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>
                            <div>
                                <h3>Dokumen Persyaratan <span>*</span></h3>
                                <p>
                                    Unggah dokumen persyaratan utama sesuai
                                    layanan yang Anda ajukan.
                                </p>
                            </div>
                        </div>

                        <label for="dokumen_persyaratan" class="upload-area">
                            <div class="upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <strong>Pilih dokumen persyaratan</strong>
                            <span>PDF, JPG, JPEG, atau PNG · maksimal 10 MB per berkas</span>
                            <small>Minimal 1 dan maksimal 3 berkas.</small>
                            <input
                                type="file"
                                id="dokumen_persyaratan"
                                name="dokumen_persyaratan[]"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                multiple
                                disabled
                                required
                            >
                        </label>

                        <div class="file-preview" id="persyaratanPreview" aria-live="polite"></div>

                        <div class="form-block-heading" style="margin-top: 28px;">
                            <div class="heading-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>
                            <div>
                                <h3>Dokumen Pendukung <span>(Opsional)</span></h3>
                                <p>
                                    Unggah surat keterangan, foto, atau dokumen
                                    tambahan yang relevan dengan permohonan.
                                </p>
                            </div>
                        </div>

                        <label for="dokumen_pendukung" class="upload-area">
                            <div class="upload-icon">
                                <i class="fa-solid fa-cloud-arrow-up"></i>
                            </div>
                            <strong>Pilih dokumen pendukung jika tersedia</strong>
                            <span>PDF, JPG, JPEG, atau PNG · maksimal 10 MB per berkas</span>
                            <small>Opsional, maksimal 3 berkas.</small>
                            <input
                                type="file"
                                id="dokumen_pendukung"
                                name="dokumen_pendukung[]"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                multiple
                                disabled
                            >
                        </label>

                        <div class="file-preview" id="pendukungPreview" aria-live="polite"></div>
                    </section>

                    <div class="form-divider"></div>

                    {{-- TOMBOL AKSI --}}
                    <div class="form-actions">
                        <a href="{{ route('masyarakat.pengaduan.index') }}" class="cancel-button">Batal</a>
                        <button type="submit" class="submit-button" id="submitButton">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span id="submitText">Kirim Pengaduan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>


@endsection