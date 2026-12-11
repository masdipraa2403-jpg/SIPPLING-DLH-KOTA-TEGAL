@extends('layouts.backend')

@section('title', 'Detail Kategori')

@section('content')
<div class="page-container">
    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('superadmin.kategori.index') }}">Data Kategori</a>
                <i class="bi bi-chevron-right"></i>
                <span>Detail</span>
            </div>
        </div>
        <a href="{{ route('superadmin.kategori.edit', $kategori->id) }}" class="btn btn-primary"><i class="bi bi-pencil" title="Edit"></i></a>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <div class="detail-icon"><i class="bi bi-tags-fill"></i></div>
            <div>
                <h2 class="page-title">Detail Kategori</h2>
                <p class="page-subtitle">Informasi lengkap mengenai kategori layanan.</p>
            </div>
        </div>

        <div class="detail-content">
            <div class="detail-item">
                <span class="detail-label">ID Kategori</span>
                <strong>{{ $kategori->id }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nama Layanan</span>
                <strong>{{ $kategori->nama_layanan }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">Bidang</span>
                <strong>{{ $kategori->bidang->nama_bidang ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span class="detail-label">Status</span>
                @if($kategori->status === 'aktif')
                    <span class="status-badge badge-success"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                @else
                    <span class="status-badge badge-secondary"><i class="bi bi-x-circle-fill"></i> Nonaktif</span>
                @endif
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Deskripsi Layanan</span>
                <div class="detail-description">
                    @if($kategori->deskripsi)
                        {{ $kategori->deskripsi }}
                    @else
                        <span class="text-muted">Tidak ada deskripsi.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="detail-footer">
            <a href="{{ route('superadmin.kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection