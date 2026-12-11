<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SIPPLING</title>
    <link rel="icon" type="image/jpg" href="{{ asset('images/logodlh.png') }}">
    <link rel="stylesheet" href="{{ asset('css/backend.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifikasi.css') }}">
    @stack('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    @php $role = auth()->user()->role; @endphp
    <div class="backend-wrapper">
        {{-- SIDEBAR --}}
        <aside class="backend-sidebar" id="backendSidebar">

            {{-- BRAND --}}
            <div class="backend-brand">
                <a href="#" class="brand-link">
                    <div class="brand-logo">
                        <img src="{{ asset('images/logodlh.png') }}" alt="Logo DLH">
                    </div>
                    <div class="brand-text">
                        <strong>SIPPLING</strong>
                        <small>Sistem Pengaduan & Permohonan Lingkungan</small>
                    </div>
                </a>
            </div>

            <div class="sidebar-content">
                <div class="menu-section-title">UTAMA</div>
                {{-- UTAMA --}}
                <ul class="sidebar-menu">
                    <li>
                        @if($role === 'SuperAdmin')
                            <a href="{{ route('superadmin.dashboard') }}" class="sidebar-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                        @elseif($role === 'KepalaBidang')
                            <a href="{{ route('kepalabidang.dashboard') }}" class="sidebar-link {{ request()->routeIs('kepalabidang.dashboard') ? 'active' : '' }}">
                        @else
                            <a href="{{ route('admin-bidang.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin-bidang.dashboard') ? 'active' : '' }}">
                        @endif
                            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
                        </a>
                    </li>
                </ul>
                {{-- MENU SUPER ADMIN --}}
                @if($role === 'SuperAdmin')
                    <div class="menu-section-title">MASTER DATA</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('superadmin.users.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}">
                                <i class="bi bi-people-fill"></i><span>Data Pengguna</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('superadmin.bidang.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.bidang.*') ? 'active' : '' }}">
                                <i class="bi bi-diagram-3-fill"></i><span>Data Bidang</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('superadmin.kategori.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.kategori.*') ? 'active' : '' }}">
                                <i class="bi bi-tags-fill"></i><span>Kategori Layanan</span>
                            </a>
                        </li>
                    </ul>

                    <div class="menu-section-title">PENGAJUAN</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('superadmin.pengaduan.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.pengaduan.*') ? 'active' : '' }}">
                                <i class="bi bi-chat-left-text-fill"></i><span>Daftar Pengajuan</span>
                            </a>
                        </li>
                    </ul>

                    <div class="menu-section-title">LAPORAN</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('superadmin.export.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.export.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan Pengajuan</span>
                            </a>
                        </li>
                    </ul>

                    <div class="menu-section-title">DOKUMENTASI</div>
                    <ul class="sidebar-menu">
                        <li><a href="{{ route('superadmin.galery.index') }}" class="sidebar-link">
                                <i class="bi bi-images"></i><span>Galeri</span>
                            </a>
                        </li>
                    </ul>

                {{-- MENU KEPALA BIDANG --}}
                @elseif($role === 'KepalaBidang')
                    <div class="menu-section-title">PENGAJUAN</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('kepalabidang.pengaduan.index') }}" class="sidebar-link {{ request()->routeIs('kepalabidang.pengaduan.*') ? 'active' : '' }}">
                                <i class="bi bi-chat-left-text-fill"></i><span>Daftar Pengajuan</span>
                            </a>
                        </li>
                    </ul>

                {{-- MENU ADMIN BIDANG --}}
                @elseif($role === 'AdminBidang')
                    <div class="menu-section-title">PENGAJUAN</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('admin-bidang.pengaduan.index') }}" class="sidebar-link {{ request()->routeIs('admin-bidang.pengaduan.*') ? 'active' : '' }}">
                                <i class="bi bi-chat-left-text-fill"></i><span>Daftar Pengajuan</span>
                            </a>
                        </li>
                    </ul>

                    <div class="menu-section-title">LAPORAN</div>
                    <ul class="sidebar-menu">
                        <li>
                            <a href="{{ route('admin-bidang.export.index') }}" class="sidebar-link {{ request()->routeIs('admin-bidang.export.*') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-bar-graph-fill"></i><span>Laporan Pengajuan</span>
                            </a>
                        </li>
                    </ul>
                @endif
            </div>

            {{-- LOGOUT --}}
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button"><i class="bi bi-box-arrow-left"></i><span>Keluar</span></button>
                </form>
            </div>
        </aside>

        {{-- MAIN AREA --}}
        <div class="backend-main">

            {{-- TOPBAR --}}
            <header class="backend-navbar">
                <div class="navbar-left">
                    <button type="button" class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
                    <div class="page-heading">
                        <h5>@yield('page-title', 'Dashboard')</h5>
                        <span>Sistem Pengaduan & Permohonan Lingkungan</span>
                    </div>
                </div>

                <div class="backend-navbar-right">

                    {{-- NOTIFICATION --}}
                    <a
                        href="{{ route('notifications.index') }}"
                        class="notification-button"
                        title="Notifikasi"
                        aria-label="Notifikasi"
                        style="position: relative;"
                    >
                        <i class="bi bi-bell"></i>

                        @php
                            $jumlahNotifikasi = auth()->user()->unreadNotifications()->count();
                        @endphp

                        @if ($jumlahNotifikasi > 0)
                            <span class="notification-dot">
                                {{ $jumlahNotifikasi > 99 ? '99+' : $jumlahNotifikasi }}
                            </span>
                        @endif
                    </a>

                    {{-- PROFILE --}}
                    <div class="backend-profile">
                        <button type="button" class="backend-profile-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Profil">
                            @if(auth()->user()->profil && auth()->user()->profil->foto)
                                <img src="{{ asset('storage/' . auth()->user()->profil->foto) }}" alt="{{ auth()->user()->nama }}" class="backend-profile-nav-avatar">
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
                                        <img src="{{ asset('storage/' . auth()->user()->profil->foto) }}" alt="{{ auth()->user()->nama }}">
                                    @else
                                        <i class="bi bi-person-fill"></i>
                                    @endif
                                </div>

                                <div class="backend-profile-user">
                                    <strong>{{ auth()->user()->nama }}</strong>
                                    <span>
                                        {{ match(auth()->user()->role) {
                                            'SuperAdmin' => 'Super Admin',
                                            'KepalaBidang' => 'Kepala Bidang',
                                            'AdminBidang' => 'Admin Bidang',
                                            default => auth()->user()->role,
                                        } }}
                                    </span>
                                </div>
                            </div>

                            <div class="dropdown-divider"></div>

                            {{-- PROFILE --}}
                            @if($role === 'SuperAdmin')
                                <a href="{{ route('superadmin.profile.index') }}" class="backend-profile-item">
                            @elseif($role === 'KepalaBidang')
                                <a href="{{ route('kepalabidang.profile.index') }}" class="backend-profile-item">
                            @else
                                <a href="{{ route('admin-bidang.profile.index') }}" class="backend-profile-item">
                            @endif
                                <i class="bi bi-person"></i><span>Profil Saya</span>
                            </a>

                            {{-- LOGOUT --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="backend-profile-item backend-profile-logout">
                                    <i class="bi bi-box-arrow-right"></i><span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <main class="backend-content">
                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="backend-footer">
                <span>© {{ date('Y') }} Dinas Lingkungan Hidup Kota Tegal</span>
                <span>SIPPLING</span>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    <script src="{{ asset('js/backend.js') }}"></script>
</body>
</html>