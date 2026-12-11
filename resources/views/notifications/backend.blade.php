@extends('layouts.backend')

@section('title', 'Notifikasi')

@section('content')
<div class="page-container notification-backend">

    {{-- HEADER HALAMAN --}}
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Notifikasi</span>
            </div>
        </div>

        @if(auth()->user()->unreadNotifications()->exists())
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-all"></i>
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill"></i>

            <div>
                <strong>Berhasil</strong>
                <span>{{ session('success') }}</span>
            </div>

            <button type="button" onclick="this.parentElement.remove()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    @endif

    {{-- RINGKASAN DAN STATISTIK --}}
    <div class="data-toolbar notification-toolbar">

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-bell-fill"></i>
            </div>

            <div class="stat-content">
                <span>Total Notifikasi</span>
                <strong>{{ $notifikasi->total() }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon notification-stat-unread">
                <i class="bi bi-envelope-fill"></i>
            </div>

            <div class="stat-content">
                <span>Belum Dibaca</span>
                <strong>{{ auth()->user()->unreadNotifications()->count() }}</strong>
            </div>
        </div>

    </div>

    {{-- DAFTAR NOTIFIKASI --}}
    <div class="data-card">

        <div class="data-card-header">
            <h2 class="page-title">Daftar Notifikasi</h2>
            <p class="page-subtitle">
                Informasi terbaru mengenai pengajuan dan penanganan
                yang perlu Anda ketahui.
            </p>
        </div>

        <div class="notification-backend-list">

            @forelse($notifikasi as $item)
                <article class="notification-backend-item
                    {{ $item->read_at ? 'is-read' : 'is-unread' }}">

                    {{-- IKON --}}
                    <div class="notification-backend-icon">
                        <i class="bi bi-bell-fill"></i>
                    </div>

                    {{-- INFORMASI --}}
                    <div class="notification-backend-content">

                        <div class="notification-backend-title">
                            <h3>
                                {{ $item->data['judul'] ?? 'Notifikasi SIPLING' }}
                            </h3>

                            @if(!$item->read_at)
                                <span class="notification-backend-badge">
                                    Baru
                                </span>
                            @else
                                <span class="notification-backend-read-label">
                                    Sudah dibaca
                                </span>
                            @endif
                        </div>

                        <p class="notification-backend-message">
                            {{ $item->data['pesan'] ?? 'Tidak ada pesan.' }}
                        </p>

                        <div class="notification-backend-meta">

                            @if(!empty($item->data['kode_pengajuan']))
                                <span>
                                    <i class="bi bi-file-earmark-text"></i>
                                    Kode Pengajuan:
                                    <strong>
                                        {{ $item->data['kode_pengajuan'] }}
                                    </strong>
                                </span>
                            @endif

                            @if(!empty($item->data['status']))
                                <span>
                                    <i class="bi bi-arrow-repeat"></i>
                                    Status:
                                    <strong>
                                        {{ ucfirst(str_replace('_', ' ', $item->data['status'])) }}
                                    </strong>
                                </span>
                            @endif

                            <span>
                                <i class="bi bi-clock"></i>
                                {{ $item->created_at->format('d-m-Y H:i') }}
                            </span>

                        </div>
                    </div>

                    {{-- AKSI --}}
                    @if(!$item->read_at)
                        <div class="notification-backend-action">
                            <form
                                action="{{ route('notifications.read', $item->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="action-btn action-view"
                                    title="Tandai sudah dibaca"
                                >
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                        </div>
                    @endif

                </article>

            @empty
                <div class="empty-state notification-backend-empty">
                    <div class="empty-icon">
                        <i class="bi bi-bell-slash"></i>
                    </div>

                    <h3>Belum Ada Notifikasi</h3>

                    <p>
                        Notifikasi pengajuan dan penanganan akan muncul
                        di sini ketika tersedia.
                    </p>
                </div>
            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($notifikasi->hasPages())
            <div class="notification-backend-pagination">
                {{ $notifikasi->links() }}
            </div>
        @endif

    </div>
</div>
@endsection