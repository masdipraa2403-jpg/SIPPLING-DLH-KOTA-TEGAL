@extends('layouts.frontend')
@section('title', 'Ubah Password')
@section('content')
    <div class="frontend-report-header"></div>
    <section class="judul-halaman">
        <div class="container">
            <div class="subtitle">Profil</div>
            <h1>Ubah <span>Password</span></h1>
            <div class="garis">
                <span></span>
            </div>
            <p>Perbarui password akun Anda.</p>
        </div>
    </section>
    <div class="password-page">
        <div class="password-card">
            <form action="{{ route('masyarakat.profile.password.update') }}" method="POST" class="password-form">
                @csrf
                @method('PUT')

                {{-- PASSWORD SAAT INI --}}
                <div class="password-group">
                    <label for="current_password">Password Saat Ini <span>*</span></label>

                    <div class="password-input-wrapper">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="current_password" name="current_password" placeholder="Masukkan password saat ini" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('current_password', this)" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    @error('current_password')
                        <small class="password-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- PASSWORD BARU --}}
                <div class="password-group">
                    <label for="password">Password Baru <span>*</span></label>
                    <div class="password-input-wrapper">
                        <i class="bi bi-lock-fill"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password baru" minlength="8" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <small class="password-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="password-group">
                    <label for="password_confirmation">Konfirmasi Password Baru <span>*</span></label>

                    <div class="password-input-wrapper">
                        <i class="bi bi-shield-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" minlength="8" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- BUTTON --}}
                <div class="password-footer">
                    <a href="{{ route('masyarakat.profile.index') }}" class="password-btn password-btn-secondary">Kembali</a>
                    <button type="submit" class="password-btn password-btn-primary">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection