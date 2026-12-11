@extends('layouts.backend')
@section('title', 'Data Galeri')
@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i><span>Data Galeri</span>
            </div>
        </div>
        <a href="{{ route('superadmin.galery.create') }}" class="btn btn-primary">Tambah Data Galeri</a>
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
            <div class="stat-icon"><i class="bi bi-images"></i></div>
            <div class="stat-content">
                <span>Total Galeri</span>
                <strong>{{ $galerys->total() }}</strong>
            </div>
        </div>

        <form action="{{ route('superadmin.galery.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama kegiatan...">
                @if(!empty($search))
                    <a href="{{ route('superadmin.galery.index') }}" class="search-clear" title="Hapus pencarian">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="data-card">
        <div class="data-card-header">
            <h2 class="page-title">Data Galeri</h2>
            <p class="page-subtitle">Kelola data galeri kegiatan pada sistem SIPLING.</p>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th width="120">Foto</th>
                        <th>Nama Kegiatan</th>
                        <th>Keterangan</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($galerys as $galery)
                        <tr>
                            <td>
                                <span class="number-badge">
                                    {{ $galerys->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                @if($galery->foto)
                                    <img src="{{ asset('storage/' . $galery->foto) }}"
                                         alt="{{ $galery->nama_kegiatan }}"
                                         style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>

                            <td>
                                <div class="data-name">
                                    <span>{{ $galery->nama_kegiatan }}</span>
                                </div>
                            </td>

                            <td>
                                @if($galery->keterangan)
                                    <span class="data-description">{{ $galery->keterangan }}</span>
                                @else
                                    <span class="text-muted">Tidak ada keterangan</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    <a href="{{ route('superadmin.galery.show', $galery->id) }}"
                                       class="action-btn action-view"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('superadmin.galery.edit', $galery->id) }}"
                                       class="action-btn action-edit"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('superadmin.galery.destroy', $galery->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus galeri ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="action-btn action-delete"
                                                title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-images"></i>
                                    </div>

                                    <h3>
                                        @if($search)
                                            Data Galeri Tidak Ditemukan
                                        @else
                                            Belum Ada Data Galeri
                                        @endif
                                    </h3>

                                    <p>
                                        @if($search)
                                            Tidak ada galeri yang cocok dengan pencarian "{{ $search }}".
                                        @else
                                            Belum ada data galeri yang ditambahkan.
                                        @endif
                                    </p>

                                    @if($search)
                                        <a href="{{ route('superadmin.galery.index') }}"
                                           class="btn btn-secondary">
                                            Reset Pencarian
                                        </a>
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
    @if($galerys->hasPages())
        <div class="pagination-wrapper">
            {{ $galerys->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection