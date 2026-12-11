@extends('layouts.backend')

@section('title', 'Tambah Pengguna')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('superadmin.users.index') }}">Data Pengguna</a>
    <i class="bi bi-chevron-right"></i>
    <span>Tambah</span>
</div>

<div class="form-card">
    <div class="form-card-header">
        <div class="form-header-icon"><i class="bi bi-person-plus-fill"></i></div>
        <div>
            <h2 class="page-title">Tambah Pengguna</h2>
            <p class="page-subtitle">Tambahkan data pengguna baru ke dalam sistem SIPLING.</p>
        </div>
    </div>
    <form action="{{ route('superadmin.users.store') }}" method="POST" class="form-content">
        @csrf

        {{-- Nama --}}
        <div class="form-group">
            <label for="nama">Nama Lengkap <span>*</span></label>
            <div class="input-wrapper">
                <i class="bi bi-person"></i>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" maxlength="100" required autofocus>
            </div>
            @error('nama')
                <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email <span>*</span></label>
            <div class="input-wrapper">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan alamat email" maxlength="255" required>
            </div>
            @error('email')
                <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
            @enderror
        </div>

        {{-- No HP 
        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <div class="input-wrapper">
                <i class="bi bi-phone"></i>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" maxlength="20">
            </div>
            @error('no_hp')
                <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
            @enderror
        </div>--}}

        {{-- Role --}}
        <div class="form-group">
            <label for="role">Role Pengguna <span>*</span></label>
            <div class="input-wrapper">
                <i class="bi bi-person-badge"></i>
                <select id="role" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="KepalaBidang" {{ old('role') == 'KepalaBidang' ? 'selected' : '' }}>Kepala Bidang</option>
                    <option value="AdminBidang" {{ old('role') == 'AdminBidang' ? 'selected' : '' }}>Admin Bidang</option>
                    <option value="Petugas" {{ old('role') == 'Petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="Masyarakat" {{ old('role') == 'Masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                </select>
            </div>
            @error('role')
                <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
            @enderror
        </div>

        {{-- Bidang --}}
        <div class="form-group">
            <label for="bidang_id">Bidang</label>
            <div class="input-wrapper">
                <i class="bi bi-diagram-3"></i>
                <select id="bidang_id" name="bidang_id">
                    <option value="">-- Pilih Bidang --</option>

                    @foreach($bidangs as $bidang)
                        <option value="{{ $bidang->id }}"
                            {{ old('bidang_id') == $bidang->id ? 'selected' : '' }}>
                            {{ $bidang->nama_bidang }}
                        </option>
                    @endforeach
                </select>
            </div>

            @error('bidang_id')
                <small class="form-error">
                    <i class="bi bi-exclamation-circle"></i> {{ $message }}
                </small>
            @enderror
        </div>

        {{-- Status --}}
        <div class="form-group">
            <label for="status">Status <span>*</span></label>
            <div class="input-wrapper">
                <i class="bi bi-toggle-on"></i>
                <select id="status" name="status" required>
                    <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            @error('status')
                <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
            @enderror
        </div>

        {{-- Password --}}
        <div class="form-group">
            <label for="current_password">Password<span>*</span></label>
            <div class="input-wrapper password-wrapper">
                <i class="bi bi-lock"></i>
                <input type="password" id="password" name="password" placeholder="Masukkan password saat ini" required>
                <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
            @error('password')
                <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru <span>*</span></label>
            <div class="input-wrapper password-wrapper">
                <i class="bi bi-shield-lock"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" minlength="8" required>
                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            </div>
        </div>

        {{-- Footer --}}
        <div class="form-footer">
            <a href="{{ route('superadmin.users.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>

@endsection
