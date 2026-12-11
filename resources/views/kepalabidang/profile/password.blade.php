@extends('layouts.backend')

@section('title', 'Ubah Password')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="{{ route('kepalabidang.dashboard') }}">Dashboard</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('kepalabidang.profile.index') }}">Profil Saya</a>
            <i class="bi bi-chevron-right"></i>
            <span>Ubah Password</span>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-header-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <div>
                <h2 class="page-title">Ubah Password</h2>
                <p class="page-subtitle">Perbarui password akun Anda.</p>
            </div>
        </div>

        <form action="{{ route('kepalabidang.profile.password.update') }}" method="POST" class="form-content">
            @csrf
            @method('PUT')

            {{-- PASSWORD SAAT INI --}}
            <div class="form-group">
                <label for="current_password">Password Saat Ini <span>*</span></label>
                <div class="input-wrapper password-wrapper">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="current_password" name="current_password" placeholder="Masukkan password saat ini" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('current_password', this)" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
                @error('current_password')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            {{-- PASSWORD BARU --}}
            <div class="form-group">
                <label for="password">Password Baru <span>*</span></label>
                <div class="input-wrapper password-wrapper">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan password baru" minlength="8" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
                @error('password')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru <span>*</span></label>
                <div class="input-wrapper password-wrapper">
                    <i class="bi bi-shield-lock"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" minlength="8" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('kepalabidang.profile.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Ubah Password</button>
            </div>
        </form>
    </div>
</div>
@endsection