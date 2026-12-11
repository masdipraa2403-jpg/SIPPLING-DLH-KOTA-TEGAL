@extends('layouts.frontend')
@section('title', 'Pelayanan lingkungan - SIPLING')
@section('content')
    <div class="frontend-report-header"></div>
    <section class="page-hero">
        <div class="page-hero-inner">

            <div class="page-hero-grid">

                {{-- JUDUL --}}
                <div>
                    <span class="page-kicker">
                        SIPPLING · DLH KOTA TEGAL
                    </span>

                    <h1>
                        Bidang dan Pelayanan
                    </h1>

                    <p>
                        Kenali bidang dan layanan yang tersedia di DLH Kota Tegal agar Anda dapat memilih layanan yang sesuai sebelum menyampaikan pengaduan.
                    </p>
                </div>

                {{-- INFORMASI DLH --}}
                <div class="page-hero-card">

                    <strong>
                        Pilih layanan yang sesuai!
                    </strong>

                    <span>
                        Kenali jenis layanan dan bidang yang menangani pengaduan Anda sebelum mengisi formulir pengaduan.
                    </span>

                </div>

            </div>

        </div>
    </section>
    <div class="frontend-page-shell">
        <div class="pelayanan-page frontend-standalone">
            <div class="pelayanan-wrap">
                <div class="heading center">
                    <div class="section-label"> <span></span> BIDANG & PELAYANAN DLH KOTA TEGAL</div>
                    <h2>Kenali bidang dan layanan<span> Dinas Lingkungan Hidup Kota Tegal.</span></h2>
                    <p>Setiap bidang memiliki tugas dan layanan yang berbeda. Kenali layanan yang tersedia agar pengaduan dapat disampaikan kepada bidang yang sesuai.</p>
                </div>
                <section class="pelayanan-grid" aria-label="Daftar pelayanan">

                    @foreach ($bidangs as $bidang)

                        @php
                            $namaBidang = strtolower($bidang->nama_bidang);

                            if (str_contains($namaBidang, 'ppklh')) {
                                $gambar = 'ppklh.jpeg';
                            } elseif (str_contains($namaBidang, 'pplh')) {
                                $gambar = 'pplh.jpeg';
                            } elseif (str_contains($namaBidang, 'pslb3')) {
                                $gambar = 'pslb3.jpeg';
                            } elseif (str_contains($namaBidang, 'uptd') || str_contains($namaBidang, 'lab')) {
                                $gambar = 'uptd.jpeg';
                            } else {
                                $gambar = 'default.png';
                            }
                        @endphp

                        <article class="pelayanan-card">

                            {{-- INFORMASI BIDANG --}}
                            <div class="pelayanan-header">

                                {{-- GAMBAR --}}
                                <div class="pelayanan-image">
                                    <img src="{{ asset('images/' . $gambar) }}"
                                        alt="{{ $bidang->nama_bidang }}">
                                </div>

                                {{-- NAMA + DESKRIPSI --}}
                                <div class="pelayanan-info">

                                    <h2>{{ $bidang->nama_bidang }}</h2>

                                    <p>
                                        {{ $bidang->deskripsi_bidang }}
                                    </p>

                                </div>

                            </div>

                            {{-- KATEGORI / LAYANAN --}}
                            @if ($bidang->kategoris->count())

                                <div class="pelayanan-layanan">

                                    <div class="pelayanan-layanan-title">
                                        <i class="fa-solid fa-list-check"></i>
                                        <span>Layanan yang tersedia</span>
                                    </div>

                                    <div class="pelayanan-layanan-list">

                                        @foreach ($bidang->kategoris as $kategori)
                                            <div class="pelayanan-layanan-item">
                                                <span class="pelayanan-layanan-icon">
                                                    <i class="fa-solid fa-check"></i>
                                                </span>

                                                <span class="pelayanan-layanan-name">
                                                    {{ $kategori->nama_layanan }}
                                                </span>
                                            </div>
                                        @endforeach

                                    </div>

                                </div>

                            @endif

                        </article>

                    @endforeach

                </section>
            </div>
        </div>
    </div>
@endsection