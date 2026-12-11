@extends('layouts.backend')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin-bidang.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin-bidang.pengaduan.index') }}">Data Pengaduan</a>
                <i class="bi bi-chevron-right"></i>
                <span>Detail</span>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <div class="detail-icon"><i class="bi bi-megaphone-fill"></i></div>
            <div>
                <h2 class="page-title">Detail Pengaduan</h2>
                <p class="page-subtitle">Informasi lengkap mengenai pengaduan masyarakat.</p>
            </div>
        </div>

        <div class="detail-content">
            <div class="detail-item">
                <span class="detail-label">Tanggal Pengaduan</span>
                <strong>{{ $pengaduan->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">Pelapor</span>
                <strong>{{ $pengaduan->masyarakat->nama ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email</span>
                <strong>{{ $pengaduan->masyarakat->email ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">No. Hp</span>
                <strong>{{ $pengaduan->masyarakat->no_hp ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Kode Pengajuan</span>
                <strong>{{ $pengaduan->kode_pengajuan }}</strong>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Jenis Pengajuan</span>
                <strong>{{ $pengaduan->jenis_pengajuan }}</strong>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Judul</span>
                <strong>{{ $pengaduan->judul }}</strong>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Lokasi</span>
                <div class="detail-description">{{ $pengaduan->lokasi }}</div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Kategori Layanan</span>
                <strong>{{ $pengaduan->kategori->nama_layanan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">Bidang</span>
                <strong>{{ $pengaduan->bidang->nama_bidang ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Deskripsi Pengaduan</span>
                <div class="detail-description">{{ $pengaduan->deskripsi }}</div>
            </div>

            <div class="detail-item">
                <span class="detail-label">Status</span>
                @php
                    $statusClass = match($pengaduan->status) {
                        'diajukan'            => 'status-badge wait',
                        'menunggu_penanganan' => 'status-badge waiting',
                        'diproses'            => 'status-badge process',
                        'selesai'             => 'status-badge success',
                        'ditolak'             => 'status-badge rejected',
                        default               => 'status-badge wait',
                    };
                @endphp
                <span class="status-badge {{ $statusClass }}">
                    @if($pengaduan->status === 'diajukan')
                    @elseif($pengaduan->status === 'menunggu_penanganan')
                    @elseif($pengaduan->status === 'diproses')
                    @elseif($pengaduan->status === 'selesai')
                    @elseif($pengaduan->status === 'ditolak')
                    @endif
                    {{ ucfirst($pengaduan->status) }}
                </span>
            </div>
            @php
                $daftarFile = is_array($pengaduan->file)
                    ? $pengaduan->file
                    : json_decode($pengaduan->file ?? '{}', true);

                $daftarFile = $daftarFile ?? [];
            @endphp

            {{-- BUKTI PENGADUAN --}}
            @if ($pengaduan->jenis_pengajuan === 'pengaduan')
                @if (!empty($daftarFile['bukti_pengaduan']))
                    <div class="detail-item detail-item-full">
                        <span class="detail-label">Bukti Pengaduan</span>

                        <div class="detail-description">
                            @foreach ($daftarFile['bukti_pengaduan'] as $file)
                                <a href="{{ asset('storage/' . $file) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary">
                                    <i class="bi bi-file-earmark-fill"></i>
                                    Lihat Bukti {{ $loop->iteration }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- SURAT PENDUKUNG (OPSIONAL) --}}
                @if (!empty($daftarFile['surat_pendukung']))
                    <div class="detail-item detail-item-full">
                        <span class="detail-label">Surat Pendukung</span>

                        <div class="detail-description">
                            @foreach ($daftarFile['surat_pendukung'] as $file)
                                <a href="{{ asset('storage/' . $file) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                    Lihat Surat Pendukung
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            {{-- DOKUMEN PERMOHONAN --}}
            @elseif ($pengaduan->jenis_pengajuan === 'permohonan')
                @if (!empty($daftarFile['dokumen_persyaratan']))
                    <div class="detail-item detail-item-full">
                        <span class="detail-label">Dokumen Persyaratan</span>

                        <div class="detail-description">
                            @foreach ($daftarFile['dokumen_persyaratan'] as $file)
                                <a href="{{ asset('storage/' . $file) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary">
                                    <i class="bi bi-file-earmark-fill"></i>
                                    Lihat Dokumen {{ $loop->iteration }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- DOKUMEN PENDUKUNG (OPSIONAL) --}}
                @if (!empty($daftarFile['dokumen_pendukung']))
                    <div class="detail-item detail-item-full">
                        <span class="detail-label">Dokumen Pendukung</span>

                        <div class="detail-description">
                            @foreach ($daftarFile['dokumen_pendukung'] as $file)
                                <a href="{{ asset('storage/' . $file) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                    Lihat Dokumen Pendukung {{ $loop->iteration }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            @if ($pengaduan->status === 'ditolak' && $pengaduan->alasan_penolakan)
                <div class="alasan-penolakan-box">
                    <div class="alasan-penolakan-header">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Alasan Penolakan</span>
                    </div>

                    <div class="alasan-penolakan-content">
                        {{ $pengaduan->alasan_penolakan }}
                    </div>
                </div>
            @endif

        </div>

        @if(in_array($pengaduan->status, ['menunggu_penanganan', 'diproses', 'selesai']))
            <div class="detail-header" style="margin-top:30px;">
                <div class="detail-icon"><i class="bi bi-tools"></i></div>
                <div>
                    <h2 class="page-title">Riwayat Penanganan</h2>
                    <p class="page-subtitle">Informasi penanganan pengaduan oleh petugas.</p>
                </div>
            </div>

            <div class="detail-content-history">
                
                @php
                    $penangananSelesai = $pengaduan->penanganan
                        ->whereNotNull('berita_acara')
                        ->last();
                @endphp

                @if ($pengaduan->status === 'selesai' && $penangananSelesai)
                    <div class="detail-content-row">
                        <div class="detail-item">
                            <span class="detail-label">Berita Acara</span>

                            <div class="detail-description">
                                <a
                                    href="{{ asset('storage/' . $penangananSelesai->berita_acara) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-primary"
                                >
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                    Lihat Berita Acara
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                @if($pengaduan->penanganan->count())
                    <div class="timeline">
                        @foreach($pengaduan->penanganan as $item)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>

                                <div class="timeline-card">
                                    <div class="timeline-petugas">
                                        {{ $item->petugas?->nama ?? 'Petugas SIPLING' }}
                                    </div>

                                    <div class="timeline-date">
                                        <i class="bi bi-calendar-fill"></i>
                                        {{ $item->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                                    </div>

                                    <div class="timeline-note">
                                        <div class="timeline-note-title">
                                            <i class="bi bi-chat-text-fill"></i>
                                            Catatan Penanganan
                                        </div>
                                        <p>{{ $item->catatan ?: 'Tidak ada catatan penanganan.' }}</p>
                                    </div>

                                    @if($item->file_hasil)
                                        <a href="{{ asset('storage/'.$item->file_hasil) }}" target="_blank" rel="noopener" class="timeline-proof">
                                            <i class="fa-solid fa-paperclip"></i>
                                            Lihat Bukti Penanganan
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="detail-item detail-item-full" style="grid-column: 1 / -1;">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-tools"></i></div>
                            <h3>Belum Ada Penanganan</h3>
                            <p>Pengaduan ini sudah disetujui dan sedang menunggu tindak lanjut dari petugas.</p>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="detail-footer gap-2">
            <a href="{{ route('admin-bidang.pengaduan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            @if ($pengaduan->status === 'diajukan')
                <div class="d-flex gap-2">
                    {{-- Tombol Setujui --}}
                    <form action="{{ route('admin-bidang.pengaduan.setujui', $pengaduan->id) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Setujui
                        </button>
                    </form>

                    {{-- Tombol Tolak: membuka modal --}}
                    <button type="button"
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTolakPengajuan">
                        <i class="bi bi-x-circle"></i> Tolak
                    </button>
                </div>

                {{-- Modal Alasan Penolakan --}}
                <div class="modal fade"
                    id="modalTolakPengajuan"
                    tabindex="-1"
                    aria-labelledby="modalTolakPengajuanLabel"
                    aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">

                            <form action="{{ route('admin-bidang.pengaduan.tolak', $pengaduan->id) }}"
                                method="POST">
                                @csrf
                                @method('PATCH')

                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalTolakPengajuanLabel">
                                        <i class="bi bi-exclamation-triangle text-danger"></i>
                                        Tolak Pengajuan
                                    </h5>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                </div>

                                <div class="modal-body">
                                    <p class="text-muted small mb-3">
                                        Masukkan alasan penolakan agar pemohon mengetahui
                                        alasan pengajuan tidak dapat disetujui.
                                    </p>

                                    <div class="mb-3">
                                        <label for="alasan_penolakan" class="form-label">
                                            Alasan Penolakan
                                            <span class="text-danger">*</span>
                                        </label>

                                        <textarea
                                            name="alasan_penolakan"
                                            id="alasan_penolakan"
                                            class="form-control @error('alasan_penolakan') is-invalid @enderror"
                                            rows="4"
                                            maxlength="5000"
                                            placeholder="Tuliskan alasan penolakan secara jelas..."
                                            required>{{ old('alasan_penolakan') }}</textarea>

                                        @error('alasan_penolakan')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <small class="text-muted">
                                            Maksimal 5.000 karakter.
                                        </small>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-x-circle"></i>
                                        Tolak Pengajuan
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@if ($errors->has('alasan_penolakan'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('modalTolakPengajuan');

            if (modalElement && window.bootstrap) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
        });
    </script>
@endif
@endsection