@extends('layouts.backend')

@section('title', 'Data Pengguna')

@section('content')
<div class="page-container">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Data Pengguna</span>
            </div>
        </div>
        <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary">Tambah Data Pengguna</a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <div>
                <strong>Berhasil</strong>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
        </div>
    @endif

    {{-- Toolbar --}}
    <div class="data-toolbar">
        {{-- Total User --}}
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-content">
                <span>Total Pengguna</span>
                <strong>{{ $users->total() }}</strong>
            </div>
        </div>

        {{-- Search --}}
        <form action="{{ route('superadmin.users.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau email...">
                @if(!empty($search))
                    <a href="{{ route('superadmin.users.index') }}" class="search-clear" title="Hapus pencarian"><i class="bi bi-x-circle-fill"></i></a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    {{-- Data Card --}}
    <div class="data-card">
        <div class="data-card-header">
            <h2 class="page-title">Data Pengguna</h2>
            <p class="page-subtitle">Kelola data pengguna yang memiliki akses pada sistem SIPLING.</p>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            {{-- Nomor --}}
                            <td><span class="number-badge">{{ $users->firstItem() + $loop->index }}</span></td>

                            {{-- Nama --}}
                            <td><div class="data-name">{{ $user->nama }}</div></td>

                            {{-- Email --}}
                            <td><span class="data-description">{{ $user->email }}</span></td>

                            {{-- No HP --}}
                            <td>{{ $user->no_hp ?? '-' }}</td>

                            {{-- Role --}}
                            <td>
                                @php
                                    $roleClass = match($user->role) {
                                        'SuperAdmin' => 'badge-danger',
                                        'KepalaBidang' => 'badge-warning',
                                        'AdminBidang' => 'badge-info',
                                        'Petugas' => 'badge-primary',
                                        'Masyarakat' => 'badge-secondary',
                                        default => 'badge-secondary',
                                    };
                                @endphp
                                <span class="status-badge {{ $roleClass }}">{{ $user->role }}</span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($user->status === 'aktif')
                                    <span class="status-badge badge-success"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                                @else
                                    <span class="status-badge badge-secondary"><i class="bi bi-x-circle-fill"></i> Nonaktif</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="action-group">
                                    {{-- Detail --}}
                                    <a href="{{ route('superadmin.users.show', $user->id) }}" class="action-btn action-view" title="Detail"><i class="bi bi-eye"></i></a>

                                    {{-- Edit --}}
                                    <a href="{{ route('superadmin.users.edit', $user->id) }}" class="action-btn action-edit" title="Edit"><i class="bi bi-pencil"></i></a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Hapus"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-people"></i></div>
                                    <h3>
                                        @if(!empty($search))
                                            Data Pengguna Tidak Ditemukan
                                        @else
                                            Belum Ada Data Pengguna
                                        @endif
                                    </h3>
                                    <p>
                                        @if(!empty($search))
                                            Tidak ada pengguna yang cocok dengan pencarian "{{ $search }}".
                                        @else
                                            Belum ada data pengguna yang ditambahkan.
                                        @endif
                                    </p>
                                    @if(!empty($search))
                                        <a href="{{ route('superadmin.users.index') }}" class="btn btn-secondary">Reset Pencarian</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div class="pagination-wrapper">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection