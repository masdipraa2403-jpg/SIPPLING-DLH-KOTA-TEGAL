<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPPLING - Sistem Pengaduan & Pengajuan Lingkungan')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logodlh.png') }}">
    <link rel="stylesheet" href="{{ asset('css/sipling.css') }}">
    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<header class="sipling-navbar">
    <div class="navbar-container">

        {{-- BRAND --}}
        <a href="{{ route('home') }}" class="sipling-brand">
            <img src="{{ asset('images/logodlh.png') }}" alt="Logo DLH Kota Tegal">

            <div>
                <strong>SIPPLING</strong>
                <span>Sistem Pengaduan & Permohonan Lingkungan</span>
            </div>
        </a>

        {{-- =====================================================
             DESKTOP NAVBAR - BELUM LOGIN
        ====================================================== --}}
        @guest
            <nav class="desktop-nav" aria-label="Navigasi utama">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}"
                   href="{{ route('home') }}">
                    Beranda
                </a>

                <a class="{{ request()->routeIs('pelayanan') ? 'active' : '' }}"
                   href="{{ route('pelayanan') }}">
                    Pelayanan
                </a>

                <a class="{{ request()->routeIs('tentang') ? 'active' : '' }}"
                   href="{{ route('tentang') }}">
                    Tentang
                </a>

                <a class="{{ request()->routeIs('cara.kerja') ? 'active' : '' }}"
                   href="{{ route('cara.kerja') }}">
                    Cara Kerja
                </a>

                <a class="{{ request()->routeIs('galeri') ? 'active' : '' }}"
                   href="{{ route('galeri') }}">
                    Galeri
                </a>

                <a class="{{ request()->routeIs('kontak') ? 'active' : '' }}"
                   href="{{ route('kontak') }}">
                    Kontak
                </a>
            </nav>

            <div class="navbar-actions">
                <a href="{{ route('login') }}"
                   class="frontend-login-btn"
                   title="Login"
                   aria-label="Login">
                    <i class="bi bi-person-circle"></i>
                </a>
            </div>
        @endguest

        {{-- =====================================================
             DESKTOP NAVBAR - SUDAH LOGIN
        ====================================================== --}}
        @auth
            <nav class="desktop-nav" aria-label="Navigasi utama">

                {{-- MASYARAKAT --}}
                @if(auth()->user()->role === 'Masyarakat')
                    <a class="{{ request()->routeIs('pelayanan') ? 'active' : '' }}"
                       href="{{ route('pelayanan') }}">
                        Pelayanan
                    </a>

                    <a class="{{ request()->routeIs('masyarakat.pengaduan.index') ? 'active' : '' }}"
                       href="{{ route('masyarakat.pengaduan.index') }}">
                        Pengajuan Saya
                    </a>

                    <a class="{{ request()->routeIs('masyarakat.pengaduan.create') ? 'active' : '' }}"
                       href="{{ route('masyarakat.pengaduan.create') }}">
                        Buat Pengajuan
                    </a>
                @endif

                {{-- PETUGAS --}}
                @if(auth()->user()->role === 'Petugas')
                    <a class="{{ request()->routeIs('petugas.pengaduan.index') ? 'active' : '' }}"
                       href="{{ route('petugas.pengaduan.index') }}">
                        Daftar Pengajuan
                    </a>

                    <a class="{{ request()->routeIs('petugas.pengaduan.riwayat') ? 'active' : '' }}"
                       href="{{ route('petugas.pengaduan.riwayat') }}">
                        Riwayat Pengajuan
                    </a>
                @endif

            </nav>

            <div class="navbar-actions">

                {{-- NOTIFIKASI --}}
                @if(in_array(auth()->user()->role, ['Masyarakat', 'Petugas']))
                    @php
                        $jumlahNotifikasiBelumDibaca =
                            auth()->user()->unreadNotifications()->count();
                    @endphp

                    <a
                        href="{{ route('notifications.index') }}"
                        class="frontend-notification-btn"
                        title="Notifikasi"
                        aria-label="Notifikasi"
                    >
                        <i class="bi bi-bell"></i>

                        @if($jumlahNotifikasiBelumDibaca > 0)
                            <span class="notification-badge">
                                {{ $jumlahNotifikasiBelumDibaca > 99
                                    ? '99+'
                                    : $jumlahNotifikasiBelumDibaca }}
                            </span>
                        @endif
                    </a>
                @endif

                {{-- PROFILE --}}
                <div class="backend-profile">
                    <button type="button"
                            class="backend-profile-btn"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            title="Profil">

                        @if(auth()->user()->profil && auth()->user()->profil->foto)
                            <img src="{{ asset('storage/' . auth()->user()->profil->foto) }}"
                                alt="{{ auth()->user()->nama }}"
                                class="backend-profile-nav-avatar">
                        @else
                            <i class="bi bi-person-circle"></i>
                        @endif

                    </button>

                    {{-- PROFILE DROPDOWN --}}
                    <div class="dropdown-menu dropdown-menu-end backend-profile-dropdown">

                        {{-- USER INFO --}}
                        <div class="backend-profile-info">
                            <div class="backend-profile-avatar">
                                @if(auth()->user()->profil && auth()->user()->profil->foto)
                                    <img src="{{ asset('storage/' . auth()->user()->profil->foto) }}"
                                        alt="{{ auth()->user()->nama }}">
                                @else
                                    <i class="bi bi-person-fill"></i>
                                @endif
                            </div>

                            <div class="backend-profile-user">
                                <strong>{{ auth()->user()->nama }}</strong>

                                @if(auth()->user()->role === 'Masyarakat')
                                    <span>Masyarakat</span>
                                @elseif(auth()->user()->role === 'Petugas')
                                    <span>Petugas</span>
                                @else
                                    <span>{{ auth()->user()->role }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>
                        @php
                            $role = auth()->user()->role;
                        @endphp
                        {{-- PROFILE --}}
                        @if($role === 'Masyarakat')
                            <a href="{{ route('masyarakat.profile.index') }}" class="backend-profile-item">
                                <i class="bi bi-person"></i>
                                <span>Profil Saya</span>
                            </a>
                        @elseif($role === 'Petugas')
                            <a href="{{ route('petugas.profile.index') }}" class="backend-profile-item">
                                <i class="bi bi-person"></i>
                                <span>Profil Saya</span>
                            </a>
                        @endif

                        {{-- LOGOUT --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="backend-profile-item backend-profile-logout">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        @endauth

        {{-- =====================================================
             MOBILE TOGGLE
        ====================================================== --}}
        <button type="button"
                class="mobile-toggle"
                id="mobileToggle"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="mobileMenu">
            <i class="bi bi-list"></i>
        </button>

        {{-- =====================================================
             MOBILE MENU
        ====================================================== --}}
        <div class="mobile-menu" id="mobileMenu">

            {{-- BELUM LOGIN --}}
            @guest
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}"
                   href="{{ route('home') }}">
                    Beranda
                </a>

                <a class="{{ request()->routeIs('pelayanan') ? 'active' : '' }}"
                   href="{{ route('pelayanan') }}">
                    Pelayanan
                </a>

                <a class="{{ request()->routeIs('tentang') ? 'active' : '' }}"
                   href="{{ route('tentang') }}">
                    Tentang
                </a>

                <a class="{{ request()->routeIs('cara.kerja') ? 'active' : '' }}"
                   href="{{ route('cara.kerja') }}">
                    Cara Kerja
                </a>

                <a class="{{ request()->routeIs('galeri') ? 'active' : '' }}"
                   href="{{ route('galeri') }}">
                    Galeri
                </a>

                <a class="{{ request()->routeIs('kontak') ? 'active' : '' }}"
                   href="{{ route('kontak') }}">
                    Kontak
                </a>

                <a href="{{ route('login') }}">
                    Login
                </a>
            @endguest

            {{-- SUDAH LOGIN --}}
            @auth

                {{-- MASYARAKAT --}}
                @if(auth()->user()->role === 'Masyarakat')
                    <a class="{{ request()->routeIs('pelayanan') ? 'active' : '' }}"
                       href="{{ route('pelayanan') }}">
                        Pelayanan
                    </a>

                    <a class="{{ request()->routeIs('masyarakat.pengaduan.index') ? 'active' : '' }}"
                       href="{{ route('masyarakat.pengaduan.index') }}">
                        Pengaduan Saya
                    </a>

                    <a class="{{ request()->routeIs('masyarakat.pengaduan.create') ? 'active' : '' }}"
                       href="{{ route('masyarakat.pengaduan.create') }}">
                        Buat Pengaduan
                    </a>

                    <a class="{{ request()->routeIs('masyarakat.profile.index') ? 'active' : '' }}"
                       href="{{ route('masyarakat.profile.index') }}">
                        Profil Saya
                    </a>

                @endif

                {{-- TEKNISI --}}
                @if(auth()->user()->role === 'Petugas')
                    <a class="{{ request()->routeIs('petugas.pengaduan.index') ? 'active' : '' }}"
                       href="{{ route('petugas.pengaduan.index') }}">
                        Pengaduan
                    </a>

                    <a class=""
                       href="">
                        Riwayat Pengaduan
                    </a>

                    <a class="{{ request()->routeIs('petugas.profile.index') ? 'active' : '' }}"
                       href="{{ route('petugas.profile.index') }}">
                        Profil Saya
                    </a>
                @endif
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger w-100" style="font-size: 14px; font-weight: 500;">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            @endauth

        </div>

    </div>
</header>

{{-- =========================================================
     CONTENT
========================================================= --}}
<main>
    @yield('content')
</main>

{{-- =========================================================
     FOOTER
========================================================= --}}
<footer class="footer">

    <div class="container footer-grid">

        {{-- BRAND --}}
        <div class="footer-brand">
            <img src="{{ asset('images/logodlh.png') }}"
                 alt="Logo DLH Kota Tegal">

            <strong>SIPPLING</strong>

            <p>
                Sistem Pengaduan & Permohonan Lingkungan
                Dinas Lingkungan Hidup Kota Tegal.
            </p>

            <div class="social">
                <a href="#" aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                <a href="#" aria-label="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>

                <a href="#" aria-label="YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>
        </div>

        {{-- NAVIGASI --}}
        <div class="footer-column">
            <h4>Navigasi</h4>

            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('pelayanan') }}">Pelayanan</a>
            <a href="{{ route('tentang') }}">Tentang</a>
            <a href="{{ route('cara.kerja') }}">Cara Kerja</a>
            <a href="{{ route('galeri') }}">Galeri</a>
            <a href="{{ route('kontak') }}">Kontak</a>
        </div>

        {{-- LAYANAN --}}
        <div class="footer-column">
            <h4>Layanan</h4>

            <a href="{{ route('masyarakat.pengaduan.create') }}">
                Buat Pengaduan
            </a>

            <a href="#">
                Cek Pengaduan
            </a>

            <a href="{{ route('pelayanan') }}">
                Pelayanan
            </a>

            <a href="{{ route('login') }}">
                Login Admin
            </a>
        </div>

        {{-- DLH --}}
        <div class="footer-column">
            <h4>DLH Kota Tegal</h4>

            <p>
                Bersama menjaga lingkungan Kota Tegal
                agar tetap bersih, sehat, dan nyaman.
            </p>
        </div>

    </div>

    <div class="footer-bottom">
        <span>
            © {{ date('Y') }} Dinas Lingkungan Hidup Kota Tegal
        </span>

        <span>SIPPLING</span>
    </div>

</footer>

{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

{{-- Custom JS --}}
<script src="{{ asset('js/sipling.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navbar = document.querySelector('.sipling-navbar');
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        /* Navbar saat scroll */
        function updateNavbar() {
            if (!navbar) return;

            navbar.classList.toggle('scrolled', window.scrollY > 20);
        }

        updateNavbar();
        window.addEventListener('scroll', updateNavbar, { passive: true });

        /* Mobile menu */
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function () {
                const isOpen = mobileMenu.classList.toggle('show');

                mobileToggle.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );

                mobileToggle.setAttribute(
                    'aria-label',
                    isOpen ? 'Tutup menu' : 'Buka menu'
                );

                const icon = mobileToggle.querySelector('i');

                if (icon) {
                    icon.classList.toggle('bi-list', !isOpen);
                    icon.classList.toggle('bi-x-lg', isOpen);
                }
            });

            /* Tutup menu setelah memilih menu */
            mobileMenu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    mobileMenu.classList.remove('show');

                    mobileToggle.setAttribute('aria-expanded', 'false');
                    mobileToggle.setAttribute('aria-label', 'Buka menu');

                    const icon = mobileToggle.querySelector('i');

                    if (icon) {
                        icon.classList.remove('bi-x-lg');
                        icon.classList.add('bi-list');
                    }
                });
            });
        }
    });
</script>

@stack('scripts')

</body>
</html>