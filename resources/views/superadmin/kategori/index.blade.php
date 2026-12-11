@extends('layouts.backend')
@section('title', 'Data Kategori')
@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i><span>Data Kategori</span>
            </div>
        </div>
        <a href="{{ route('superadmin.kategori.create') }}" class="btn btn-primary">Tambah Data Kategori</a>
    </div>

    @if(session('success'))
        <div class="alert-box alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <div><strong>Berhasil</strong><span>{{ session('success') }}</span></div>
            <button type="button" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>
        </div>
    @endif

    <div class="data-toolbar">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-tags-fill"></i></div>
            <div class="stat-content">
                <span>Total Kategori</span>
                <strong>{{ $kategoris->total() }}</strong>
            </div>
        </div>

        <form action="{{ route('superadmin.kategori.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama layanan...">
                @if(!empty($search))
                    <a href="{{ route('superadmin.kategori.index') }}" class="search-clear" title="Hapus pencarian">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="data-card">
        <div class="data-card-header">
            <h2 class="page-title">Data Kategori</h2>
            <p class="page-subtitle">Kelola data kategori layanan pengaduan pada sistem SIPLING.</p>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Layanan</th>
                        <th>Bidang</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $kategori)
                        <tr>
                            <td><span class="number-badge">{{ $kategoris->firstItem() + $loop->index }}</span></td>
                            <td>
                                <div class="data-name">
                                    <span>{{ $kategori->nama_layanan }}</span>
                                </div>
                            </td>
                            <td>
                                @if($kategori->bidang)
                                    <span class="data-description">{{ $kategori->bidang->nama_bidang }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($kategori->deskripsi)
                                    <span class="data-description">{{ $kategori->deskripsi }}</span>
                                @else
                                    <span class="text-muted">Tidak ada deskripsi</span>
                                @endif
                            </td>
                            <td>
                                @if($kategori->status === 'aktif')
                                    <span class="status-badge badge-success">
                                        <i class="bi bi-check-circle-fill"></i> Aktif
                                    </span>
                                @else
                                    <span class="status-badge badge-secondary">
                                        <i class="bi bi-x-circle-fill"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('superadmin.kategori.show', $kategori->id) }}" class="action-btn action-view" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('superadmin.kategori.edit', $kategori->id) }}" class="action-btn action-edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('superadmin.kategori.destroy', $kategori->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-tags"></i></div>
                                    <h3>
                                        @if($search)
                                            Data Kategori Tidak Ditemukan
                                        @else
                                            Belum Ada Data Kategori
                                        @endif
                                    </h3>
                                    <p>
                                        @if($search)
                                            Tidak ada kategori yang cocok dengan pencarian "{{ $search }}".
                                        @else
                                            Belum ada data kategori yang ditambahkan.
                                        @endif
                                    </p>
                                    @if($search)
                                        <a href="{{ route('superadmin.kategori.index') }}" class="btn btn-secondary">Reset Pencarian</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- Pagination --}}
    @if($kategoris->hasPages())
        <div class="pagination-wrapper">
            {{ $kategoris->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection