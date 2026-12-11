@extends('layouts.frontend')

@section('title', 'Notifikasi - SIPLING')

@section('content')

<div class="frontend-report-header"></div>

<section class="judul-halaman">
    <div class="container">
        <div class="subtitle">Pusat Informasi</div>
        <h1>Notifikasi <span>Anda</span></h1>

        <div class="garis">
            <span></span>
        </div>

        <p>
            Pantau informasi terbaru mengenai pengajuan dan penanganan
            Anda melalui sistem SIPLING.
        </p>
    </div>
</section>

<section class="frontend-notification-section">
    <div class="frontend-notification-container">

        {{-- HEADER NOTIFIKASI --}}
        <div class="frontend-notification-heading">

            @if(auth()->user()->unreadNotifications()->exists())
                <form
                    action="{{ route('notifications.read-all') }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="frontend-notification-read-all">
                        <i class="bi bi-check2-all"></i>
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="frontend-notification-alert">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- DAFTAR NOTIFIKASI --}}
        <div class="frontend-notification-list">
            @forelse($notifikasi as $item)

                <article class="frontend-notification-item
                    {{ $item->read_at ? 'is-read' : 'is-unread' }}">

                    <div class="frontend-notification-icon">
                        <i class="bi bi-bell-fill"></i>
                    </div>

                    <div class="frontend-notification-content">

                        <div class="frontend-notification-title">
                            <h3>
                                {{ $item->data['judul'] ?? 'Notifikasi SIPLING' }}
                            </h3>

                            @if(!$item->read_at)
                                <span class="frontend-notification-badge">
                                    Baru
                                </span>
                            @endif
                        </div>

                        <p class="frontend-notification-message">
                            {{ $item->data['pesan'] ?? 'Tidak ada pesan.' }}
                        </p>

                        <div class="frontend-notification-meta">
                            @if(!empty($item->data['kode_pengajuan']))
                                <span>
                                    <i class="bi bi-file-earmark-text"></i>
                                    {{ $item->data['kode_pengajuan'] }}
                                </span>
                            @endif

                            <span>
                                <i class="bi bi-clock"></i>
                                {{ $item->created_at->format('d-m-Y H:i') }}
                            </span>
                        </div>
                    </div>

                    @if(!$item->read_at)
                        <div class="frontend-notification-action">
                            <form
                                action="{{ route('notifications.read', $item->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" title="Tandai sudah dibaca">
                                    <i class="bi bi-check2"></i>
                                    <span>Dibaca</span>
                                </button>
                            </form>
                        </div>
                    @endif

                </article>

            @empty

                <div class="frontend-notification-empty">
                    <div class="frontend-notification-empty-icon">
                        <i class="bi bi-bell-slash"></i>
                    </div>

                    <h3>Belum Ada Notifikasi</h3>

                    <p>
                        Notifikasi mengenai pengajuan Anda akan muncul
                        di halaman ini ketika tersedia.
                    </p>
                </div>

            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($notifikasi->hasPages())
            <div class="frontend-notification-pagination">
                {{ $notifikasi->links() }}
            </div>
        @endif

    </div>
</section>

@endsection