@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">

            {{-- ================= BRAND ================= --}}
            <div class="brand-panel">

                <div class="brand-content">

                    {{-- NAMA SISTEM --}}
                    <div class="brand-title">
                        <span>SIPPLING</span>
                    </div>

                    {{-- GARIS AKSEN --}}
                    <div class="brand-line">
                        <span></span>
                    </div>

                    {{-- LOGO --}}
                    <img
                        src="{{ asset('images/logodlh.png') }}"
                        alt="Logo Kota Tegal"
                        class="brand-logo"
                    >

                    {{-- DESKRIPSI SISTEM --}}
                    <p class="brand-description">
                        Sistem Pengaduan & Permohonan Lingkungan
                    </p>

                    {{-- INSTANSI --}}
                    <div class="brand-office">
                        Dinas Lingkungan Hidup Kota Tegal
                    </div>

                </div>

                {{-- BAGIAN BAWAH --}}
                <div class="brand-bottom">
                    <span class="green-dot"></span>
                    <span>LAYANAN PENGADUAN & PERMOHONAN LINGKUNGAN</span>
                </div>

            </div>

            {{-- ================= LOGIN FORM ================= --}}
            <div class="auth-form-panel">
                <div class="form-inner">

                    <div class="form-heading">
                        
                        <h1>Login</h1>
                        <p>
                            Silakan masuk menggunakan akun Anda
                            untuk mengakses sistem.
                        </p>
                    </div>

                    {{-- SUCCESS --}}
                    @if (session('success'))
                        <div class="auth-alert alert-success-custom">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>

                            <button
                                type="button"
                                data-bs-dismiss="alert"
                                aria-label="Close"
                            >
                                &times;
                            </button>
                        </div>
                    @endif

                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="auth-alert alert-danger-custom">
                            <i class="bi bi-exclamation-circle-fill"></i>

                            <div>
                                <strong>Login gagal</strong>

                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('login.process') }}"
                    >
                        @csrf

                        {{-- EMAIL --}}
                        <div class="form-field">
                            <label for="email">Email</label>

                            <div class="modern-input @error('email') input-error @enderror">
                                <div class="input-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Masukkan email"
                                    autocomplete="email"
                                    required
                                    autofocus
                                >
                            </div>

                            @error('email')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="form-field">
                            <label for="password">Password</label>

                            <div class="modern-input @error('password') input-error @enderror">
                                <div class="input-icon">
                                    <i class="bi bi-lock"></i>
                                </div>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required 
                                >
                                <button type="button" class="password-toggle" onclick="togglePassword('password', this)" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                            </div>

                            @error('password')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        {{-- OPTIONS --}}
                        <div class="form-options">
                            <label class="remember">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                >

                                <span class="custom-checkbox"></span>
                                <span class="remember-text">
                                    Ingat saya
                                </span>
                            </label>

                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="auth-link"
                                >
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        {{-- BUTTON --}}
                        <button
                            type="submit"
                            class="auth-button"
                        >
                            <span>Masuk</span>
                        </button>

                        {{-- REGISTER --}}
                        <div class="register-text">
                            <span>Belum memiliki akun?</span>

                            <a href="{{ route('register') }}">
                                Daftar sekarang
                            </a>
                        </div>
                    </form>

                    {{-- FOOTER 
                    <div class="form-footer">
                        <span></span>

                        <p>
                            © {{ date('Y') }} Dinas Lingkungan Hidup Kota Tegal
                        </p>

                        <span></span>
                    </div>--}}

                </div>
            </div>

        </div>
    </div>
</div>
@endsection