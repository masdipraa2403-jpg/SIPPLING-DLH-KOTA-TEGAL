@extends('layouts.backend')
@section('title', 'Data Bidang')
@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Data Bidang</span>
            </div>
        </div>
        <a href="{{ route('superadmin.bidang.create') }}" class="btn btn-primary">Tambah Data Bidang</a>
    </div>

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

    <div class="data-toolbar">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-diagram-3-fill"></i>
            </div>
            <div class="stat-content">
                <span>Total Bidang</span>
                <strong>{{ $bidangs->count() }}</strong>
            </div>
        </div>

        <form action="{{ route('superadmin.bidang.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama bidang...">

                @if(!empty($search))
                    <a href="{{ route('superadmin.bidang.index') }}" class="search-clear" title="Hapus pencarian">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="data-card">
        <div class="data-card-header">
            <h2 class="page-title">Data Bidang</h2>
            <p class="page-subtitle">Kelola data bidang yang terdapat pada Dinas Lingkungan Hidup.</p>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="70">No</th>
                        <th>Nama Bidang</th>
                        <th>Deskripsi</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bidangs as $bidang)
                        <tr>
                            <td>
                                <span class="number-badge">
                                    {{ $loop->iteration }}
                                </span>
                            </td>

                            <td>
                                <div class="data-name">
                                    <span>{{ $bidang->nama_bidang }}</span>
                                </div>
                            </td>

                            <td>
                                @if($bidang->deskripsi_bidang)
                                    <span class="data-description">
                                        {{ $bidang->deskripsi_bidang }}
                                    </span>
                                @else
                                    <span class="text-muted">Tidak ada deskripsi</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    <a href="{{ route('superadmin.bidang.show', $bidang->id) }}"
                                       class="action-btn action-view"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('superadmin.bidang.edit', $bidang->id) }}"
                                       class="action-btn action-edit"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('superadmin.bidang.destroy', $bidang->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus bidang ini?')">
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
                            <td colspan="4" class="empty-cell">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-search"></i>
                                    </div>

                                    <h3>
                                        @if($search)
                                            Data Tidak Ditemukan
                                        @else
                                            Belum Ada Data Bidang
                                        @endif
                                    </h3>

                                    <p>
                                        @if($search)
                                            Tidak ada bidang yang cocok dengan pencarian "{{ $search }}".
                                        @else
                                            Belum ada data bidang yang ditambahkan.
                                        @endif
                                    </p>

                                    @if($search)
                                        <a href="{{ route('superadmin.bidang.index') }}"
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
</div>
@endsection