@extends('layouts.backend')
@section('title', 'Tambah Galeri')
@section('content')
<div class="breadcrumb">
    <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('superadmin.galery.index') }}">Data Galeri</a>
    <i class="bi bi-chevron-right"></i>
    <span>Tambah</span>
</div>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-header-icon"><i class="bi bi-images"></i></div>
        <div>
            <h2 class="page-title">Tambah Galeri</h2>
            <p class="page-subtitle">Tambahkan dokumentasi kegiatan baru ke dalam sistem SIPLING.</p>
        </div>
    </div>

    <form action="{{ route('superadmin.galery.store') }}" method="POST" enctype="multipart/form-data" class="form-content">
        @csrf

        {{-- Nama Kegiatan --}}
        <div class="form-group">
            <label for="nama_kegiatan">Nama Kegiatan <span>*</span></label>
            <div class="input-wrapper">
                <i class="bi bi-calendar-event"></i>
                <input type="text"
                       id="nama_kegiatan"
                       name="nama_kegiatan"
                       value="{{ old('nama_kegiatan') }}"
                       placeholder="Masukkan nama kegiatan"
                       maxlength="255"
                       required
                       autofocus>
            </div>
            @error('nama_kegiatan')
                <small class="form-error">
                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                </small>
            @enderror
        </div>

        {{-- Foto --}}
        <div class="form-group">
            <label for="foto">Foto <span>*</span></label>

            <label for="foto" class="galery-upload-area">
                <div class="galery-upload-icon">
                    <i class="bi bi-image"></i>
                </div>

                <div class="galery-upload-text">
                    <strong>Pilih foto kegiatan</strong>
                    <span>JPG, JPEG, PNG, atau WEBP</span>
                    <small>Maksimal ukuran file 2 MB</small>
                </div>

                <input type="file"
                    id="foto"
                    name="foto"
                    class="galery-upload-input"
                    accept="image/jpeg,image/png,image/webp"
                    required>
            </label>
            <div class="file-preview" id="filePreview" aria-live="polite"></div>

            @error('foto')
                <small class="galery-upload-error">
                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                </small>
            @enderror
        </div>

        {{-- Keterangan --}}
        <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan"
                      name="keterangan"
                      rows="5"
                      placeholder="Masukkan keterangan kegiatan...">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <small class="form-error">
                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                </small>
            @enderror
        </div>

        <div class="form-footer">
            <a href="{{ route('superadmin.galery.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection