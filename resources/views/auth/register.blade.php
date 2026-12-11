@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')

<div class="auth-page">
    <div class="auth-container">

        {{-- =====================================================
             AUTH CARD
             SAMA SEPERTI LOGIN AGAR BRAND & FORM SEJAJAR
        ====================================================== --}}
        <div class="auth-card register-card">

            {{-- ================= BRAND / LEFT ================= --}}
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
                        Sistem Informasi Pengaduan dan Permohonan Lingkungan
                    </p>

                    {{-- INSTANSI --}}
                    <div class="brand-office">
                        Dinas Lingkungan Hidup Kota Tegal
                    </div>

                </div>

                {{-- BAGIAN BAWAH BRAND --}}
                <div class="brand-bottom">
                    <span class="green-dot"></span>
                    <span>LAYANAN PENGADUAN DAN PERMOHONAN LINGKUNGAN</span>
                </div>

            </div>


            {{-- ================= REGISTER / RIGHT ================= --}}
            <div class="auth-form-panel">

                <div class="form-inner register-inner">

                    {{-- HEADER --}}
                    <div class="form-heading">
                        <h1>Daftar</h1>

                        <p>
                            Buat akun untuk menggunakan layanan
                            pengaduan lingkungan.
                        </p>
                    </div>


                    {{-- ================= ERROR MESSAGE ================= --}}
                    @if ($errors->any())

                        <div class="auth-alert alert-danger-custom">

                            <i class="bi bi-exclamation-circle-fill"></i>

                            <div>
                                <strong>Pendaftaran gagal</strong>

                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>

                    @endif


                    {{-- ================= FORM ================= --}}
                    <form
                        method="POST"
                        action="{{ route('register.process') }}"
                    >

                        @csrf


                        {{-- ================= NAMA LENGKAP ================= --}}
                        <div class="form-field">

                            <label for="nama">
                                Nama Lengkap
                            </label>

                            <div class="modern-input @error('nama') input-error @enderror">

                                <div class="input-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    placeholder="Masukkan nama lengkap"
                                    autocomplete="name"
                                    required
                                    autofocus
                                >

                            </div>

                            @error('nama')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- ================= ALAMAT ================= --}}
                        <div class="form-field">

                            <label for="alamat">
                                Alamat
                            </label>

                            <div class="modern-input @error('alamat') input-error @enderror">

                                <div class="input-icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>

                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    placeholder="Masukkan alamat lengkap"
                                    autocomplete="street-address"
                                    required
                                >{{ old('alamat') }}</textarea>

                            </div>

                            @error('alamat')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- ================= EMAIL ================= --}}
                        <div class="form-field">

                            <label for="email">
                                Email
                            </label>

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
                                >

                            </div>

                            @error('email')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- ================= NOMOR HP ================= --}}
                        <div class="form-field">

                            <label for="no_hp">
                                Nomor HP
                            </label>

                            <div class="modern-input @error('no_hp') input-error @enderror">

                                <div class="input-icon">
                                    <i class="bi bi-phone"></i>
                                </div>

                                <input
                                    type="tel"
                                    id="no_hp"
                                    name="no_hp"
                                    value="{{ old('no_hp') }}"
                                    placeholder="Contoh: 081234567890"
                                    autocomplete="tel"
                                >

                            </div>

                            @error('no_hp')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- ================= PASSWORD ================= --}}
                        <div class="form-field">

                            <label for="password">
                                Password
                            </label>

                            <div class="modern-input @error('password') input-error @enderror">

                                <div class="input-icon">
                                    <i class="bi bi-lock"></i>
                                </div>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Buat password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="togglePassword('password', this)"
                                    aria-label="Tampilkan password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            @error('password')
                                <small class="field-error">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- ================= KONFIRMASI PASSWORD ================= --}}
                        <div class="form-field">

                            <label for="password_confirmation">
                                Konfirmasi Password
                            </label>

                            <div class="modern-input">

                                <div class="input-icon">
                                    <i class="bi bi-shield-lock"></i>
                                </div>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi password"
                                    autocomplete="new-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    onclick="togglePassword('password_confirmation', this)"
                                    aria-label="Tampilkan password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                        </div>


                        {{-- ================= REGISTER BUTTON ================= --}}
                        <button
                            type="submit"
                            class="auth-button"
                        >
                            <span>Daftar</span>
                        </button>


                        {{-- ================= LINK LOGIN ================= --}}
                        <div class="register-text">

                            <span>
                                Sudah memiliki akun?
                            </span>

                            <a href="{{ route('login') }}">
                                Masuk sekarang
                            </a>

                        </div>

                    </form>


                    {{-- ================= FOOTER ================= 
                    <div class="form-footer">

                        <span></span>

                        <p>
                            © {{ date('Y') }}
                            Dinas Lingkungan Hidup Kota Tegal
                        </p>

                        <span></span>

                    </div>--}}

                </div>

            </div>

        </div>
        {{-- END AUTH CARD --}}

    </div>
</div>

@endsection