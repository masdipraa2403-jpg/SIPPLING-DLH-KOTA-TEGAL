@extends('layouts.backend')

@section('title', 'Data Pengaduan')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('admin-bidang.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Data Pengaduan</span>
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

        <form action="{{ route('admin-bidang.pengaduan.index') }}" method="GET" class="search-form">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul pengaduan...">
                @if(!empty($search))
                    <a href="{{ route('admin-bidang.pengaduan.index') }}" class="search-clear" title="Hapus pencarian">
                        <i class="bi bi-x-circle-fill"></i>
                    </a>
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
                    Melihat dan memantau seluruh data pengajuan masyarakat pada {{ $user->bidang->nama_bidang ?? 'bidang Anda' }}.
                </p>
            </div>

            <form action="{{ route('admin-bidang.pengaduan.index') }}" method="GET" class="filter-form">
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
                        <th>Pengaduan</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $pengaduan)
                        <tr>
                            <td><span class="number-badge">{{ $pengaduans->firstItem() + $loop->index }}</span></td>
                            <td>
                                {{ $pengaduan->judul }}</div>
                            </td>
                            <td>
                                {{ $pengaduan->masyarakat->nama ?? '-' }}
                            </td>
                            <td>
                                {{ $pengaduan->kategori->nama_layanan ?? '-' }}
                            </td>
                            <td>
                                <span class="data-description">{{ $pengaduan->lokasi }}</span>
                            </td>
                            <td>
                                @if($pengaduan->status === 'diajukan')
                                    <span class="status-badge wait">Diajukan</span>
                                @elseif($pengaduan->status === 'menunggu_penanganan')
                                    <span class="status-badge waiting">Menunggu Penanganan</span>
                                @elseif($pengaduan->status === 'diproses')
                                    <span class="status-badge process">Diproses</span>
                                @elseif($pengaduan->status === 'selesai')
                                    <span class="status-badge success">Selesai</span>
                                @elseif($pengaduan->status === 'ditolak')
                                    <span class="status-badge rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin-bidang.pengaduan.show', $pengaduan->id) }}" class="action-btn action-view" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    {{--<a href="{{ route('admin-bidang.pengaduan.edit', $pengaduan->id) }}" class="action-btn action-edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin-bidang.pengaduan.destroy', $pengaduan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>--}}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-cell">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-megaphone"></i></div>
                                    <h3>{{ $search ? 'Data Pengaduan Tidak Ditemukan' : 'Belum Ada Data Pengaduan' }}</h3>
                                    <p>{{ $search ? 'Tidak ada pengaduan yang cocok dengan pencarian "' . $search . '".' : 'Belum ada pengaduan masyarakat pada bidang Anda.' }}</p>
                                    @if($search)
                                        <a href="{{ route('admin-bidang.pengaduan.index') }}" class="btn btn-secondary">Reset Pencarian</a>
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