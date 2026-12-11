@extends('layouts.backend')

@section('title', 'Detail Pengguna')

@section('content')

<div class="page-header">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('superadmin.users.index') }}">Data Pengguna</a>
            <i class="bi bi-chevron-right"></i>
            <span>Detail</span>
        </div>
    </div>
    <a href="{{ route('superadmin.users.edit', $user->id) }}" class="btn btn-primary">
        <i class="bi bi-pencil" title="Edit"></i>
    </a>
</div>

<div class="detail-card">
    <div class="detail-header">
        <div class="detail-icon">
            <i class="bi bi-person-fill"></i>
        </div>
        <div>
            <h2 class="page-title">Detail Pengguna</h2>
            <p class="page-subtitle">Informasi lengkap mengenai pengguna.</p>
        </div>
    </div>


<div class="detail-content">

    {{-- Foto Profil --}}
    <div class="detail-item">
        <div>
            @if($user->profil && $user->profil->foto)
                <img src="{{ asset('storage/' . $user->profil->foto) }}"
                    alt="{{ $user->nama }}">
            @else
                <div class="user-avatar">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
            @endif
        </div>
    </div>
    
    {{-- Status --}}
    <div class="detail-item">
        <span class="detail-label">Status</span>
        <strong>
            @if($user->status === 'aktif')
                <span class="status-badge badge-success">
                    <i class="bi bi-check-circle-fill"></i>
                    Aktif
                </span>
            @else
                <span class="status-badge badge-secondary">
                    <i class="bi bi-x-circle-fill"></i>
                    Nonaktif
                </span>
            @endif
        </strong>
    </div>

    {{-- Nama --}}
    <div class="detail-item">
        <span class="detail-label">Nama Lengkap</span>
        <strong>{{ $user->nama }}</strong>
    </div>

    {{-- Email --}}
    <div class="detail-item">
        <span class="detail-label">Email</span>
        <strong>{{ $user->email }}</strong>
    </div>

    {{-- No HP --}}
    <div class="detail-item">
        <span class="detail-label">Nomor HP</span>
        <strong>{{ $user->no_hp ?? '-' }}</strong>
    </div>

    {{-- Profesi --}}
    @if ($user->role !== 'Masyarakat')
        <div class="detail-item">
            <span class="detail-label">Profesi</span>
            <strong>{{ $user->profil?->profesi ?? '-' }}</strong>
        </div>
    @endif

    {{-- Role --}}
    <div class="detail-item">
        <span class="detail-label">Role</span>
        <strong>{{ $user->role }}</strong>
    </div>

    {{-- Bidang --}}
    @if ($user->role !== 'Masyarakat')
        <div class="detail-item">
            <span class="detail-label">Bidang</span>
            <strong>{{ $user->bidang?->nama_bidang ?? '-' }}</strong>
        </div>
    @endif

</div>

<div class="detail-footer">
    <a href="{{ route('superadmin.users.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>


</div>

@endsection
