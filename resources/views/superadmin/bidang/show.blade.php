@extends('layouts.backend')

@section('title', 'Detail Bidang')

@section('content')
<div class="page-container">

    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('superadmin.bidang.index') }}">Data Bidang</a>
                <i class="bi bi-chevron-right"></i>
                <span>Detail</span>
            </div>
        </div>
        <a href="{{ route('superadmin.bidang.edit', $bidang->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil" title="Edit"></i>
            
        </a>
    </div>

    <div class="detail-card">
        <div class="detail-header">
            <div class="detail-icon">
                <i class="bi bi-diagram-3-fill"></i>
            </div>
            <div>
                <h2 class="page-title">Detail Bidang</h2>
                <p class="page-subtitle">Informasi lengkap mengenai bidang.</p>
            </div>
        </div>

        <div class="detail-content">

            <div class="detail-item">
                <span class="detail-label">Nama Bidang</span>
                <strong>{{ $bidang->nama_bidang }}</strong>
            </div>

            <div class="detail-item detail-item-full">
                <span class="detail-label">Deskripsi Bidang</span>
                <div class="detail-description">
                    @if($bidang->deskripsi_bidang)
                        {{ $bidang->deskripsi_bidang }}
                    @else
                        <span class="text-muted">Tidak ada deskripsi.</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="detail-footer">
            <a href="{{ route('superadmin.bidang.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</div>
@endsection