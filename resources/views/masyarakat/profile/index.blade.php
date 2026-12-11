@extends('layouts.frontend')
@section('title', 'Profil Saya')
@section('content')
    <div class="frontend-report-header"></div>
    <section class="judul-halaman">
        <div class="container">
            <div class="subtitle">Profil</div>
            <h1>Profil <span>Saya</span></h1>
            <div class="garis">
                <span></span>
            </div>
            <p>Informasi akun dan data profil.</p>
        </div>
    </section>
    <div class="profile-page">
        <div class="profile-card">
            {{-- BAGIAN KIRI --}}
            <div class="profile-info">
                <div class="profile-details">
                    <div class="profile-detail-item">
                        <div class="profile-label">
                            <span class="profile-label-icon"><i class="bi bi-envelope-fill"></i></span>
                            <span>Email</span>
                        </div>
                        <strong>{{ $user->email }}</strong>
                    </div>

                    <div class="profile-detail-item">
                        <div class="profile-label">
                            <span class="profile-label-icon"><i class="bi bi-phone-fill"></i></span>
                            <span>Nomor HP</span>
                        </div>
                        <strong>{{ $user->no_hp ?? '-' }}</strong>
                    </div>

                    <div class="profile-detail-item">
                        <div class="profile-label">
                            <span class="profile-label-icon"><i class="bi bi-phone-fill"></i></span>
                            <span>Alamat</span>
                        </div>
                        <strong>{{ $user->profil->alamat ?? '-' }}</strong>
                    </div>

                    <div class="profile-detail-item">
                        <div class="profile-label">
                            <span class="profile-label-icon"><i class="bi bi-shield-fill-check"></i></span>
                            <span>Status Akun</span>
                        </div>
                        @if($user->status === 'aktif')
                            <span class="profile-status active">
                                <i class="bi bi-check-circle-fill"></i> Aktif
                            </span>
                        @else
                            <span class="profile-status inactive">
                                <i class="bi bi-x-circle-fill"></i> Nonaktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN --}}
            <div class="profile-side">
                <div class="profile-photo-wrapper">
                    @if($user->profil && $user->profil->foto)
                        <img src="{{ asset('storage/' . $user->profil->foto) }}" alt="Foto Profil" class="profile-photo">
                    @else
                        <div class="profile-photo-placeholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    @endif
                </div>

                <div class="profile-user-name">{{ $user->nama }}</div>

                <span class="profile-role">
                    <i class="bi bi-person-badge-fill"></i>
                    {{ $user->role }}
                </span>

                <div class="profile-actions">
                    <a href="{{ route('masyarakat.profile.edit') }}" class="profile-action-btn edit">
                        <span>Edit Profil</span>
                    </a>
                    <a href="{{ route('masyarakat.profile.password') }}" class="profile-action-btn password">
                        <span>Ubah Password</span>
                    </a>
                </div>
            </div>

        </div>


    </div>
@endsection
