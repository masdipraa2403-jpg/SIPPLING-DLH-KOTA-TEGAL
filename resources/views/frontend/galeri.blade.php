
@extends('layouts.frontend')
@section('title', 'Galeri Kegiatan - SIPLING')
@section('content')
    <div class="frontend-report-header"></div>
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-grid">
                <div>
                    <span class="page-kicker">SIPPLING · DLH KOTA TEGAL</span>
                    <h1>Galeri Kegiatan</h1>
                    <p>Dokumentasi kegiatan dan kolaborasi lingkungan Kota Tegal.</p>
                </div>
                <div class="page-hero-card">
                    <strong>Dokumentasi Kegiatan</strong>
                    <span>Lihat dokumentasi kegiatan dan kolaborasi DLH Kota Tegal dalam menjaga dan melestarikan lingkungan.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section gallery">
        <div class="container">
            <div class="heading center">
                <div class="section-label">
                    <span></span> KEGIATAN LINGKUNGAN
                </div>

                <h2>Bersama menjaga<span> Kota Tegal</span></h2>
            </div>

            <div class="gallery-grid">
                @foreach ($galeris as $galeri)
                    <div
                        class="gallery-item"
                        data-bs-toggle="modal"
                        data-bs-target="#galeriModal{{ $galeri->id }}"
                    >
                        <img
                            src="{{ asset('storage/' . $galeri->foto) }}"
                            alt="{{ $galeri->nama_kegiatan }}"
                            loading="lazy"
                        >

                        <span>{{ $galeri->nama_kegiatan }}</span>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade"
                        id="galeriModal{{ $galeri->id }}"
                        tabindex="-1"
                        aria-labelledby="galeriModalLabel{{ $galeri->id }}"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title"
                                        id="galeriModalLabel{{ $galeri->id }}">
                                        {{ $galeri->nama_kegiatan }}
                                    </h5>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Close">
                                    </button>
                                </div>

                                <div class="modal-body">
                                    <img
                                        src="{{ asset('storage/' . $galeri->foto) }}"
                                        alt="{{ $galeri->nama_kegiatan }}"
                                        class="img-fluid w-100 rounded mb-3"
                                    >

                                    @if ($galeri->keterangan)
                                        <p class="mb-0">
                                            {{ $galeri->keterangan }}
                                        </p>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- QR DOKUMENTASI --}}
    <section class="section gallery-qr">
        <div class="container">
            <div class="gallery-qr-wrapper">
                <div class="gallery-qr-content">
                    <div class="section-label">
                        <span></span>
                        DOKUMENTASI LAINNYA
                    </div>

                    <h2>
                        Lihat dokumentasi lain
                        <span>melalui pemindaian QR Code.</span>
                    </h2>

                    <div class="gallery-qr-note">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                        <span>Scan QR Code menggunakan kamera ponsel Anda.</span>
                    </div>
                </div>

                <div class="gallery-qr-image">
                    <div class="gallery-qr-frame">
                        <img src="{{ asset('images/scan.jpeg') }}" alt="QR Code Dokumentasi Kegiatan">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
