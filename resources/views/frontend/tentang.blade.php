@extends('layouts.frontend')
@section('title', 'Tentang SIPLING')
@section('content')

    <div class="frontend-report-header"></div>

    {{-- PAGE HERO --}}
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-grid">

                <div>
                    <span class="page-kicker">
                        SIPPLING · DLH KOTA TEGAL
                    </span>

                    <h1>Tentang SIPPLING</h1>

                    <p>
                        Mengenal SIPPLING sebagai platform digital Dinas
                        Lingkungan Hidup Kota Tegal untuk menyampaikan
                        pengaduan dan permohonan layanan lingkungan
                        secara lebih mudah dan transparan.
                    </p>
                </div>

                <div class="page-hero-card">
                    <strong>
                        Dinas Lingkungan Hidup Kota Tegal
                    </strong>

                    <span>
                        SIPPLING memudahkan masyarakat melaporkan
                        permasalahan lingkungan maupun mengajukan
                        permohonan layanan, seperti peminjaman lahan
                        taman, melalui satu platform digital.
                    </span>

                    <a href="#visi-misi" class="page-hero-link">
                        Lihat visi dan misi
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- TENTANG SIPLING --}}
    <section class="section about">
        <div class="container about-grid">

            {{-- GAMBAR --}}
            <div class="about-images">
                <img
                    class="about-main"
                    src="{{ asset('images/frontend/kegiatan-2.JPG') }}"
                    alt="Kegiatan DLH Kota Tegal"
                    loading="lazy"
                >

                <img
                    class="about-small"
                    src="{{ asset('images/frontend/kegiatan-3.JPG') }}"
                    alt="Kegiatan penghijauan Kota Tegal"
                    loading="lazy"
                >
            </div>

            {{-- KONTEN --}}
            <div class="about-content">
                <div class="section-label">
                    <span></span>
                    TENTANG SIPPLING
                </div>

                <h2>
                    Pengaduan dan permohonan layanan
                    <span>lebih mudah dan dekat</span>
                    dengan masyarakat.
                </h2>

                <p>
                    SIPPLING (Sistem Informasi Pengaduan & Permohonan Lingkungan)
                    merupakan platform digital Dinas Lingkungan Hidup
                    Kota Tegal yang memudahkan masyarakat mengakses
                    pelayanan lingkungan secara online.
                </p>

                <p>
                    Masyarakat dapat menggunakan SIPPLING untuk dua
                    kebutuhan: melaporkan permasalahan lingkungan
                    atau mengajukan permohonan layanan sesuai kategori
                    yang tersedia. Setiap pengaduan dan permohonan
                    diproses oleh bidang terkait sesuai jenis layanan
                    dan ketentuan yang berlaku.
                </p>

                <div class="features">

                    {{-- FEATURE 1 --}}
                    <div class="feature">
                        <i class="fa-solid fa-triangle-exclamation"></i>

                        <div>
                            <strong>Pengaduan Lingkungan</strong>
                            <span>
                                Laporkan permasalahan seperti sampah,
                                pencemaran, atau gangguan lingkungan
                                dengan informasi yang jelas.
                            </span>
                        </div>
                    </div>

                    {{-- FEATURE 2 --}}
                    <div class="feature">
                        <i class="fa-solid fa-file-lines"></i>

                        <div>
                            <strong>Permohonan Layanan</strong>
                            <span>
                                Ajukan permohonan layanan, seperti
                                peminjaman lahan taman, dengan
                                melengkapi data dan dokumen persyaratan.
                            </span>
                        </div>
                    </div>

                    {{-- FEATURE 3 --}}
                    <div class="feature">
                        <i class="fa-solid fa-eye"></i>

                        <div>
                            <strong>Pantau Status</strong>
                            <span>
                                Periksa perkembangan pengaduan atau
                                permohonan melalui akun SIPLING.
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- VISI DAN MISI DLH KOTA TEGAL --}}
    <section class="section visi-misi" id="visi-misi">
        <div class="container visi-misi-grid">

            {{-- KONTEN VISI MISI --}}
            <div class="visi-misi-content">
                <div class="section-label">
                    <span></span>
                    VISI DAN MISI DLH KOTA TEGAL
                </div>

                <h2>
                    Pelestarian lingkungan hidup
                    <span>yang berkelanjutan.</span>
                </h2>

                {{-- VISI --}}
                <div class="visi-misi-item">
                    <h4>Visi</h4>

                    <p>
                        Terwujudnya Peningkatan Pelestarian Lingkungan Hidup
                        Yang Berkelanjutan melalui Pelayanan Prima.
                    </p>
                </div>

                {{-- MISI --}}
                <div class="visi-misi-item">
                    <h4>Misi</h4>

                    <div class="visi-misi-list">
                        <div class="visi-misi-list-item">
                            <span>1</span>
                            <p>
                                Meningkatkan ketaatan terhadap peraturan lingkungan hidup.
                            </p>
                        </div>

                        <div class="visi-misi-list-item">
                            <span>2</span>
                            <p>
                                Meningkatkan kualitas lingkungan hidup
                                melalui perizinan lingkungan.
                            </p>
                        </div>

                        <div class="visi-misi-list-item">
                            <span>3</span>
                            <p>
                                Mengoptimalkan kapasitas kelembagaan
                                lingkungan hidup.
                            </p>
                        </div>

                        <div class="visi-misi-list-item">
                            <span>4</span>
                            <p>
                                Meningkatkan kualitas pelayanan bidang
                                lingkungan hidup.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- GAMBAR --}}
            <div class="visi-misi-image">
                <img
                    src="{{ asset('images/ktegal.png') }}"
                    alt="Kota Tegal"
                    loading="lazy"
                >
            </div>

        </div>
    </section>

@endsection