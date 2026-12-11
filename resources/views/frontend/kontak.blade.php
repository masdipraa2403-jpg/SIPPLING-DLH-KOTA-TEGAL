@extends('layouts.frontend')
@section('title', 'Kontak - SIPLING')
@section('content')
    <div class="frontend-report-header"></div>
    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-grid">
                <div>
                    <span class="page-kicker">SIPPLING · DLH KOTA TEGAL</span>
                    <h1>Kontak</h1>
                    <p>Informasi kontak dan kanal komunikasi SIPPLING Dinas Lingkungan Hidup Kota Tegal.</p>
                </div>
                <div class="page-hero-card">
                    <strong>Hubungi Kami</strong>
                    <span>Hubungi Dinas Lingkungan Hidup Kota Tegal melalui kanal komunikasi yang tersedia untuk mendapatkan informasi dan bantuan terkait layanan lingkungan.</span>
                </div>
            </div>
        </div>
    </section>
    <section class="section contact">
        <div class="container">
            <div class="heading center">
                <div class="section-label"><span></span> kONTAK</div>
                <h2> Butuh informasi <span>lebih lanjut?</span></h2>
            </div>
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="contact-content">
                            <small>TELEPON</small>
                            <strong>(0283)-356787</strong>
                            <span>Senin - Jumat, jam kerja</span>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-content">
                            <small>EMAIL</small>
                            <strong>dlh@tegalkota.org</strong>
                            <span>Kirim pertanyaan Anda</span>
                        </div>
                    </div>
   
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-brands fa-instagram"></i>
                        </div>

                        <div class="contact-content">
                            <small>INSTAGRAM</small>
                            <strong>@dlh.kotategal</strong>
                            <span>Hubungi kami melalui Instagram</span>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div class="contact-content">
                            <small>WHATSAPP</small>
                            <strong>08xx-xxxx-xxxx</strong>
                            <span>Hubungi melalui WhatsApp</span>
                        </div>
                    </div>
                </div>

                <div class="contact-map">
                    <div class="map-label">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <strong>Dinas Lingkungan Hidup Kota Tegal</strong>
                            <span>Kota Tegal, Jawa Tengah</span>
                        </div>
                    </div>
                    <iframe
                        src="https://www.google.com/maps?q=Dinas%20Lingkungan%20Hidup%20Kota%20Tegal&output=embed"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>
@endsection