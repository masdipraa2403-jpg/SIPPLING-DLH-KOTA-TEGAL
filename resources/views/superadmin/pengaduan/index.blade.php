@extends('layouts.backend')
@section('title', 'Data Pengaduan')
@section('content')

<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i><span>Data Pengaduan</span>
            </div>
        </div>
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
            <div class="stat-icon"><i class="bi bi-megaphone-fill"></i></div>
            <div class="stat-content">
                <span>Total Pengaduan</span>
                <strong>{{ $pengaduans->total() }}</strong>
            </div>
        </div>

        <form action="{{ route('superadmin.pengaduan.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul pengaduan...">
                @if(!empty($search))
                    <a href="{{ route('superadmin.pengaduan.index') }}" class="search-clear" title="Hapus pencarian"><i class="bi bi-x-circle-fill"></i></a>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>

    <div class="data-card">
        <div class="data-card-header">
            <div class="header-info">
                <h2 class="page-title">Data Pengajuan</h2>
                <p class="page-subtitle">
                    Melihat dan memantau seluruh data pengajuan masyarakat pada sistem SIPLING.
                </p>
            </div>

            <form action="{{ route('superadmin.pengaduan.index') }}" method="GET" class="filter-form">
                <select name="jenis_pengajuan" id="jenis_pengajuan"
                        onchange="this.form.submit()">
                    <option value="semua"
                        {{ request('jenis_pengajuan', 'semua') === 'semua' ? 'selected' : '' }}>
                        Semua Pengajuan
                    </option>
                    <option value="pengaduan"
                        {{ request('jenis_pengajuan') === 'pengaduan' ? 'selected' : '' }}>
                        Pengaduan
                    </option>
                    <option value="permohonan"
                        {{ request('jenis_pengajuan') === 'permohonan' ? 'selected' : '' }}>
                        Permohonan
                    </option>
                </select>
            </form>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Judul Pengaduan</th>
                        <th>Masyarakat</th>
                        <th>Kategori</th>
                        <th>Bidang</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $pengaduan)
                        <tr>
                            <td><span class="number-badge">{{ $pengaduans->firstItem() + $loop->index }}</span></td>
                            <td>
                                <div class="data-name">
                                    <span>{{ $pengaduan->judul }}</span>
                                </div>
                            </td>
                            <td>
                                @if($pengaduan->masyarakat)
                                    <span class="data-description">{{ $pengaduan->masyarakat->nama }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($pengaduan->kategori)
                                    <span class="data-description">{{ $pengaduan->kategori->nama_layanan }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($pengaduan->bidang)
                                    <span class="data-description">{{ $pengaduan->bidang->nama_bidang }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = match($pengaduan->status) {
                                        'diajukan'            => 'status-badge wait',
                                        'menunggu_penanganan' => 'status-badge waiting',
                                        'diproses'            => 'status-badge process',
                                        'selesai'             => 'status-badge success',
                                        'ditolak'             => 'status-badge rejected',
                                        default               => 'status-badge wait',
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    @if($pengaduan->status === 'diajukan')
                                    @elseif($pengaduan->status === 'menunggu_penanganan')
                                    @elseif($pengaduan->status === 'diproses')
                                    @elseif($pengaduan->status === 'selesai')
                                    @elseif($pengaduan->status === 'ditolak')
                                    @endif
                                    {{ ucfirst($pengaduan->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('superadmin.pengaduan.show', $pengaduan->id) }}" class="action-btn action-view" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('superadmin.pengaduan.destroy', $pengaduan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">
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
                            <td colspan="7" class="empty-cell">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-megaphone"></i></div>
                                    <h3>
                                        @if($search)
                                            Data Pengaduan Tidak Ditemukan
                                        @else
                                            Belum Ada Data Pengaduan
                                        @endif
                                    </h3>
                                    <p>
                                        @if($search)
                                            Tidak ada pengaduan yang cocok dengan pencarian "{{ $search }}".
                                        @else
                                            Belum ada data pengaduan masyarakat yang ditambahkan.
                                        @endif
                                    </p>
                                    @if($search)
                                        <a href="{{ route('superadmin.pengaduan.index') }}" class="btn btn-secondary">Reset Pencarian</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengaduans->hasPages())
            <div class="pagination-wrapper">
                {{ $pengaduans->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
