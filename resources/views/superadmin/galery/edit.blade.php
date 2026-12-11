@extends('layouts.backend')

@section('title', 'Edit Kategori')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('superadmin.kategori.index') }}">Data Kategori</a>
                <i class="bi bi-chevron-right"></i>
                <span>Edit</span>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-header-icon"><i class="bi bi-tags-fill"></i></div>
            <div>
                <h2 class="page-title">Edit Kategori</h2>
                <p class="page-subtitle">Edit data kategori layanan sistem SIPLING.</p>
            </div>
        </div>

        <form action="{{ route('superadmin.kategori.update', $kategori->id) }}" method="POST" class="form-content">
            @csrf
            @method('PUT')

            {{-- Nama Layanan --}}
            <div class="form-group">
                <label for="nama_layanan">Nama Layanan <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-tag"></i>
                    <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $kategori->nama_layanan) }}" placeholder="Masukkan nama layanan" maxlength="255" required autofocus>
                </div>
                @error('nama_layanan')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label for="deskripsi">Deskripsi Layanan</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Masukkan deskripsi layanan...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            {{-- Bidang --}}
            <div class="form-group">
                <label for="bidang_id">Bidang <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-diagram-3"></i>
                    <select id="bidang_id" name="bidang_id" required>
                        <option value="">-- Pilih Bidang --</option>
                        @foreach($bidangs as $bidang)
                            <option value="{{ $bidang->id }}" {{ old('bidang_id', $kategori->bidang_id) == $bidang->id ? 'selected' : '' }}>{{ $bidang->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
                @error('bidang_id')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label for="status">Status <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-toggle-on"></i>
                    <select id="status" name="status" required>
                        <option value="aktif" {{ old('status', $kategori->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $kategori->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                @error('status')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-footer">
                <a href="{{ route('superadmin.kategori.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection