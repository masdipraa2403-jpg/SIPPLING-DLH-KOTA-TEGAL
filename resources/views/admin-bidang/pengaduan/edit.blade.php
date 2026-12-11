@extends('layouts.backend')

@section('title', 'Edit Pengaduan')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin-bidang.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('admin-bidang.pengaduan.index') }}">Data Pengaduan</a>
                <i class="bi bi-chevron-right"></i>
                <span>Edit</span>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-header-icon"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h2 class="page-title">Edit Pengaduan</h2>
                <p class="page-subtitle">Perbarui data pengaduan masyarakat.</p>
            </div>
        </div>

        <form action="{{ route('admin-bidang.pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data" class="form-content">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Masyarakat</label>
                <div class="input-wrapper">
                    <i class="bi bi-person"></i>
                    <input type="text" value="{{ $pengaduan->masyarakat->nama ?? '-' }}" readonly>
                </div>
            </div>

            <div class="form-group">
                <label>Kategori Layanan</label>
                <div class="input-wrapper">
                    <i class="bi bi-tags"></i>
                    <input type="text" value="{{ $pengaduan->kategori->nama_layanan ?? '-' }}" readonly>
                </div>
            </div>

            <div class="form-group">
                <label>Bidang</label>
                <div class="input-wrapper">
                    <i class="bi bi-diagram-3"></i>
                    <input type="text" value="{{ $pengaduan->bidang->nama_bidang ?? '-' }}" readonly>
                </div>
            </div>

            <div class="form-group">
                <label for="judul">Judul Pengaduan <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-card-heading"></i>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $pengaduan->judul) }}" placeholder="Masukkan judul pengaduan" required>
                </div>
                @error('judul')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Pengaduan <span>*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="6" placeholder="Masukkan deskripsi pengaduan..." required>{{ old('deskripsi', $pengaduan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi <span>*</span></label>
                <textarea id="lokasi" name="lokasi" rows="3" placeholder="Masukkan lokasi kejadian..." required>{{ old('lokasi', $pengaduan->lokasi) }}</textarea>
                @error('lokasi')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto">Foto Pengaduan</label>
                @if($pengaduan->foto)
                    <div class="current-photo">
                        <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto Pengaduan">
                        <span>Foto saat ini</span>
                    </div>
                @endif
                <div class="input-wrapper">
                    <i class="bi bi-image"></i>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp">
                </div>
                <small class="form-help">Kosongkan jika tidak ingin mengganti foto.</small>
                @error('foto')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status Pengaduan <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-toggle-on"></i>
                    <select id="status" name="status" required>
                        <option value="menunggu" {{ old('status', $pengaduan->status) === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ old('status', $pengaduan->status) === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ old('status', $pengaduan->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ old('status', $pengaduan->status) === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                @error('status')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-footer">
                <a href="{{ route('admin-bidang.pengaduan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection