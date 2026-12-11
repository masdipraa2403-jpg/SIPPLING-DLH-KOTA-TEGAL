document.addEventListener('DOMContentLoaded', function () {
    // =========================================================
    // NAVBAR DAN MENU MOBILE
    // =========================================================
    const navbar = document.querySelector('.sipling-navbar');
    const mobileToggle = document.getElementById('mobileToggle');
    const mainNav = document.getElementById('mainNav');

    function handleScroll() {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        }
    }

    handleScroll();

    window.addEventListener('scroll', handleScroll, {
        passive: true
    });

    if (mobileToggle && mainNav) {
        mobileToggle.addEventListener('click', function () {
            const isOpen = mainNav.classList.toggle('show');

            mobileToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            mobileToggle.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu' : 'Buka menu'
            );

            const icon = mobileToggle.querySelector('i');

            if (icon) {
                icon.classList.toggle('bi-list', !isOpen);
                icon.classList.toggle('bi-x-lg', isOpen);
            }
        });

        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mainNav.classList.remove('show');

                mobileToggle.setAttribute('aria-expanded', 'false');
                mobileToggle.setAttribute('aria-label', 'Buka menu');

                const icon = mobileToggle.querySelector('i');

                if (icon) {
                    icon.classList.remove('bi-x-lg');
                    icon.classList.add('bi-list');
                }
            });
        });
    }

    // =========================================================
    // FORM PENGADUAN DAN PERMOHONAN
    // =========================================================
    const form = document.getElementById('complaintForm');
    const jenis = document.getElementById('jenis_pengajuan');

    const fotoSection = document.getElementById('fotoSection');
    const suratSection = document.getElementById('suratSection');
    const stepBukti = document.getElementById('stepBukti');
    const step02 = document.querySelector('.form-step[data-step="2"]');

    const kategori = document.getElementById('kategori_id');
    const lokasi = document.getElementById('lokasi');
    const judul = document.getElementById('judul');
    const deskripsi = document.getElementById('deskripsi');
    const charCount = document.getElementById('charCount');

    const filePengaduan = document.getElementById('file_pengaduan');
    const suratPendukung = document.getElementById('surat_pendukung');
    const dokumenPersyaratan = document.getElementById('dokumen_persyaratan');
    const dokumenPendukung = document.getElementById('dokumen_pendukung');

    const maxSize = 10 * 1024 * 1024;
    const maxFiles = 3;
    const ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'pdf'];

    // Hubungkan setiap input dengan area preview-nya.
    const daftarUpload = [
        {
            input: filePengaduan,
            preview: document.getElementById('filePengaduanPreview'),
            multiple: true
        },
        {
            input: suratPendukung,
            preview: document.getElementById('suratPendukungPreview'),
            multiple: false
        },
        {
            input: dokumenPersyaratan,
            preview: document.getElementById('persyaratanPreview'),
            multiple: true
        },
        {
            input: dokumenPendukung,
            preview: document.getElementById('pendukungPreview'),
            multiple: true
        }
    ].filter(function (item) {
        return item.input && item.preview;
    });

    // =========================================================
    // LANGKAH 02 - DETAIL PENGAJUAN
    // =========================================================
    function updateStep02() {
        if (!step02) return;

        const detailLengkap =
            !!(kategori && kategori.value.trim()) &&
            !!(lokasi && lokasi.value.trim()) &&
            !!(judul && judul.value.trim()) &&
            !!(deskripsi && deskripsi.value.trim());

        step02.classList.toggle('completed', detailLengkap);
    }

    [kategori, lokasi, judul, deskripsi].forEach(function (input) {
        if (!input) return;

        input.addEventListener('input', updateStep02);
        input.addEventListener('change', updateStep02);
    });

    // =========================================================
    // PENGHITUNG KARAKTER DESKRIPSI
    // =========================================================
    function updateCounter() {
        if (deskripsi && charCount) {
            charCount.textContent =
                deskripsi.value.length.toLocaleString('id-ID') +
                ' / 5.000';
        }

        updateStep02();
    }

    if (deskripsi) {
        deskripsi.addEventListener('input', updateCounter);
    }

    // =========================================================
    // LANGKAH 03 - STATUS BUKTI/DOKUMEN
    // =========================================================
    function updateStepBukti() {
        if (!stepBukti || !jenis) return;

        const permohonan = jenis.value === 'permohonan';

        const inputWajib = permohonan
            ? dokumenPersyaratan
            : filePengaduan;

        const fileAda = !!(
            inputWajib &&
            inputWajib.files &&
            inputWajib.files.length > 0
        );

        stepBukti.classList.toggle('completed', fileAda);
        stepBukti.classList.toggle('active', !fileAda);
    }

    // =========================================================
    // WARNA AREA UPLOAD
    // =========================================================
    function updateWarnaUpload(input) {
        const area = input.closest('.upload-area');
        if (!area) return;

        const fileAda = !!(input.files && input.files.length > 0);

        area.classList.toggle('file-selected', fileAda);
        area.classList.toggle('has-file', fileAda);
    }

    // =========================================================
    // VALIDASI FILE
    // =========================================================
    function validasiBerkas(file) {
        const nama = file.name.toLowerCase();
        const ekstensi = nama.includes('.')
            ? nama.split('.').pop()
            : '';

        if (!ekstensiDiizinkan.includes(ekstensi)) {
            return 'Format berkas harus PDF, JPG, JPEG, atau PNG.';
        }

        if (file.size > maxSize) {
            return 'Ukuran setiap berkas maksimal 10 MB.';
        }

        if (
            ekstensi === 'pdf' &&
            file.type !== 'application/pdf'
        ) {
            return 'Berkas PDF tidak valid.';
        }

        if (
            ['jpg', 'jpeg'].includes(ekstensi) &&
            file.type !== 'image/jpeg'
        ) {
            return 'Berkas JPG/JPEG tidak valid.';
        }

        if (
            ekstensi === 'png' &&
            file.type !== 'image/png'
        ) {
            return 'Berkas PNG tidak valid.';
        }

        return null;
    }

    // =========================================================
    // RESET INPUT DAN PREVIEW
    // =========================================================
    function resetUpload(input, preview) {
        if (!input) return;

        input.value = '';

        if (preview) {
            preview.replaceChildren();
        }

        updateWarnaUpload(input);
        updateStepBukti();
    }

    // =========================================================
    // MEMBUAT PREVIEW SATU FILE
    // =========================================================
    function buatPreviewFile(file, input, preview, index) {
        const item = document.createElement('div');
        item.className = 'selected-file';

        // Thumbnail gambar atau ikon PDF.
        const thumb = document.createElement('div');
        thumb.className = 'selected-file-thumb';

        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            const objectUrl = URL.createObjectURL(file);

            img.src = objectUrl;
            img.alt = 'Pratinjau gambar';

            img.onload = function () {
                URL.revokeObjectURL(objectUrl);
            };

            img.onerror = function () {
                URL.revokeObjectURL(objectUrl);
            };

            thumb.appendChild(img);
        } else {
            const icon = document.createElement('i');

            icon.className = file.type === 'application/pdf'
                ? 'fa-solid fa-file-pdf'
                : 'fa-solid fa-file';

            icon.style.cssText =
                'display:grid;place-items:center;width:100%;height:100%;' +
                'font-size:24px;color:#dc2626;';

            thumb.appendChild(icon);
        }

        // Informasi file.
        const info = document.createElement('div');
        info.className = 'selected-file-info';

        const name = document.createElement('strong');
        name.textContent = file.name;
        name.title = file.name;

        const size = document.createElement('span');
        size.textContent =
            (file.size / 1024 / 1024).toFixed(2) + ' MB';

        info.append(name, size);

        // Tombol hapus.
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'remove-file';
        remove.setAttribute('aria-label', 'Hapus file ' + file.name);
        remove.title = 'Hapus file';

        const removeIcon = document.createElement('i');
        removeIcon.className = 'fa-solid fa-xmark';
        remove.appendChild(removeIcon);

        remove.addEventListener('click', function () {
            const transfer = new DataTransfer();

            Array.from(input.files).forEach(function (currentFile, i) {
                if (i !== index) {
                    transfer.items.add(currentFile);
                }
            });

            input.files = transfer.files;

            // Render ulang agar indeks tombol hapus selalu benar.
            renderPreview(input, preview);
        });

        item.append(thumb, info, remove);

        return item;
    }

    // =========================================================
    // RENDER PREVIEW DAN VALIDASI INPUT
    // =========================================================
    function renderPreview(input, preview) {
        preview.replaceChildren();

        const files = Array.from(input.files || []);

        updateWarnaUpload(input);

        if (!files.length) {
            updateStepBukti();
            return;
        }

        const konfigurasi = daftarUpload.find(function (item) {
            return item.input === input;
        });

        const multiple = konfigurasi
            ? konfigurasi.multiple
            : input.multiple;

        if (multiple && files.length > maxFiles) {
            alert('Maksimal 3 berkas untuk setiap bagian unggahan.');
            resetUpload(input, preview);
            return;
        }

        for (const file of files) {
            const error = validasiBerkas(file);

            if (error) {
                alert(file.name + ': ' + error);
                resetUpload(input, preview);
                return;
            }
        }

        files.forEach(function (file, index) {
            preview.appendChild(
                buatPreviewFile(file, input, preview, index)
            );
        });

        updateStepBukti();
    }

    // Pasang event hanya satu kali untuk setiap input.
    daftarUpload.forEach(function (item) {
        item.input.addEventListener('change', function () {
            renderPreview(item.input, item.preview);
        });
    });

    // =========================================================
    // GANTI JENIS PENGAJUAN
    // =========================================================
    function updateJenis() {
        if (!jenis) return;

        const permohonan = jenis.value === 'permohonan';

        if (fotoSection) fotoSection.hidden = permohonan;
        if (suratSection) suratSection.hidden = !permohonan;

        if (filePengaduan) {
            filePengaduan.required = !permohonan;
            filePengaduan.disabled = permohonan;
        }

        if (suratPendukung) {
            suratPendukung.disabled = permohonan;
        }

        if (dokumenPersyaratan) {
            dokumenPersyaratan.required = permohonan;
            dokumenPersyaratan.disabled = !permohonan;
        }

        if (dokumenPendukung) {
            dokumenPendukung.disabled = !permohonan;
        }

        const setText = function (id, text) {
            const element = document.getElementById(id);
            if (element) element.textContent = text;
        };

        setText(
            'formTitle',
            permohonan
                ? 'Ajukan Permohonan Layanan'
                : 'Mari sampaikan pengaduan Anda'
        );

        setText(
            'detailTitle',
            permohonan ? 'Detail Permohonan' : 'Detail Pengaduan'
        );

        setText(
            'detailDescription',
            permohonan
                ? 'Jelaskan layanan yang Anda butuhkan.'
                : 'Jelaskan permasalahan lingkungan yang terjadi.'
        );

        const deskripsiLabel = document.getElementById('deskripsiLabel');

        if (deskripsiLabel) {
            deskripsiLabel.innerHTML =
                (permohonan
                    ? 'Keterangan Permohonan'
                    : 'Keterangan Pengaduan') + ' <span>*</span>';
        }

        if (deskripsi) {
            deskripsi.placeholder = permohonan
                ? 'Jelaskan tujuan permohonan, layanan yang dibutuhkan, dan informasi pendukung.'
                : 'Jelaskan waktu kejadian, kondisi lingkungan, lokasi, dampak, dan informasi penting lainnya.';
        }

        setText(
            'sidebarBuktiTitle',
            permohonan ? 'Dokumen Permohonan' : 'Bukti Pengaduan'
        );

        setText(
            'sidebarBuktiText',
            permohonan
                ? 'Unggah dokumen persyaratan dan pendukung'
                : 'Unggah foto atau PDF bukti pengaduan'
        );

        setText(
            'tipsFileText',
            permohonan
                ? 'Lengkapi dokumen persyaratan layanan.'
                : 'Sertakan foto atau PDF bukti yang jelas.'
        );

        setText(
            'submitText',
            permohonan ? 'Kirim Permohonan' : 'Kirim Pengaduan'
        );

        // Bersihkan berkas dari jenis form yang tidak aktif.
        if (permohonan) {
            resetUpload(
                filePengaduan,
                document.getElementById('filePengaduanPreview')
            );

            resetUpload(
                suratPendukung,
                document.getElementById('suratPendukungPreview')
            );
        } else {
            resetUpload(
                dokumenPersyaratan,
                document.getElementById('persyaratanPreview')
            );

            resetUpload(
                dokumenPendukung,
                document.getElementById('pendukungPreview')
            );
        }

        updateStepBukti();
    }

    if (jenis) {
        jenis.addEventListener('change', updateJenis);
    }

    // =========================================================
    // VALIDASI SEBELUM SUBMIT
    // =========================================================
    if (form) {
        form.addEventListener('submit', function (event) {
            const permohonan = jenis && jenis.value === 'permohonan';

            const wajib = permohonan
                ? dokumenPersyaratan
                : filePengaduan;

            if (!wajib || !wajib.files.length) {
                event.preventDefault();

                alert(
                    permohonan
                        ? 'Silakan unggah minimal satu dokumen persyaratan.'
                        : 'Silakan unggah minimal satu foto atau PDF bukti pengaduan.'
                );

                if (wajib) wajib.focus();
                return;
            }

            const inputAktif = permohonan
                ? [dokumenPersyaratan, dokumenPendukung]
                : [filePengaduan, suratPendukung];

            for (const input of inputAktif) {
                if (!input || input.disabled) continue;

                const files = Array.from(input.files || []);

                if (input.multiple && files.length > maxFiles) {
                    event.preventDefault();
                    alert('Maksimal 3 berkas untuk setiap bagian unggahan.');
                    input.focus();
                    return;
                }

                for (const file of files) {
                    const error = validasiBerkas(file);

                    if (error) {
                        event.preventDefault();
                        alert(file.name + ': ' + error);
                        input.focus();
                        return;
                    }
                }
            }

            // Nonaktifkan tombol hanya jika validasi lolos.
            const submitButton = form.querySelector(
                '.submit-button, #submitButton'
            );

            if (submitButton) {
                submitButton.disabled = true;

                const buttonText = document.getElementById('submitText')
                    || submitButton.querySelector('span');

                if (buttonText) {
                    buttonText.textContent = 'Mengirim...';
                }
            }
        });
    }

    // =========================================================
    // PREVIEW FOTO PROFIL (DARI SCRIPT LAMA)
    // =========================================================
    const fotoInput = document.getElementById('foto');
    const profilePreview = document.getElementById('profilePreview');
    const profilePlaceholder = document.getElementById('profilePlaceholder');

    if (fotoInput && profilePreview) {
        fotoInput.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, atau PNG.');

                fotoInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');

                fotoInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                profilePreview.src = e.target.result;
                profilePreview.style.display = 'block';

                if (profilePlaceholder) {
                    profilePlaceholder.style.display = 'none';
                }
            };

            reader.readAsDataURL(file);
        });
    }

    // =========================================================
    // INISIALISASI AWAL
    // =========================================================
    updateCounter();
    updateStep02();

    // Inisialisasi jenis tanpa menghapus file saat halaman pertama kali dibuka.
    if (jenis) {
        const permohonan = jenis.value === 'permohonan';

        if (fotoSection) fotoSection.hidden = permohonan;
        if (suratSection) suratSection.hidden = !permohonan;

        if (filePengaduan) {
            filePengaduan.required = !permohonan;
            filePengaduan.disabled = permohonan;
        }

        if (suratPendukung) suratPendukung.disabled = permohonan;

        if (dokumenPersyaratan) {
            dokumenPersyaratan.required = permohonan;
            dokumenPersyaratan.disabled = !permohonan;
        }

        if (dokumenPendukung) dokumenPendukung.disabled = !permohonan;
    }

    daftarUpload.forEach(function (item) {
        if (item.input.files && item.input.files.length) {
            renderPreview(item.input, item.preview);
        } else {
            updateWarnaUpload(item.input);
        }
    });

    updateStepBukti();
    
    // =========================================================
    // PREVIEW HASIL PENANGANAN PETUGAS
    // =========================================================
    const fileInput = document.getElementById('file_hasil');
    const preview = document.getElementById('detail-image-preview');

    // Pasang fitur preview hanya jika kedua elemen ditemukan.
    if (fileInput && preview) {
        function renderPreview() {
            // Cegah error jika elemen preview tidak lagi tersedia.
            if (!preview || !preview.isConnected) return;

            preview.replaceChildren();
            preview.style.display = 'none';

            const file = fileInput.files && fileInput.files[0];
            if (!file) return;

            // Validasi format dan ukuran file.
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'application/pdf'
            ];
            const maxSize = 10 * 1024 * 1024;

            if (!allowedTypes.includes(file.type)) {
                alert('Format file harus JPG, JPEG, PNG, WEBP, atau PDF.');
                fileInput.value = '';
                return;
            }

            if (file.size > maxSize) {
                alert('Ukuran file maksimal 10 MB.');
                fileInput.value = '';
                return;
            }

            // Buat wadah preview file.
            const item = document.createElement('div');
            item.className = 'selected-file';

            // Tampilkan thumbnail gambar atau ikon PDF.
            const thumb = document.createElement('div');
            thumb.className = 'selected-file-thumb';

            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                const objectUrl = URL.createObjectURL(file);

                img.src = objectUrl;
                img.alt = 'Pratinjau bukti penanganan';

                img.onload = function () {
                    URL.revokeObjectURL(objectUrl);
                };
                img.onerror = function () {
                    URL.revokeObjectURL(objectUrl);
                };

                thumb.appendChild(img);
            } else {
                const icon = document.createElement('i');
                icon.className = 'fa-solid fa-file-pdf';
                icon.style.cssText =
                    'display:grid;place-items:center;width:100%;height:100%;' +
                    'font-size:24px;color:#dc2626;';
                thumb.appendChild(icon);
            }

            // Tampilkan nama dan ukuran file.
            const info = document.createElement('div');
            info.className = 'selected-file-info';

            const name = document.createElement('strong');
            name.textContent = file.name;
            name.title = file.name;

            const size = document.createElement('span');
            size.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

            info.append(name, size);

            // Buat tombol untuk menghapus file yang dipilih.
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'remove-file';
            remove.setAttribute('aria-label', 'Hapus file ' + file.name);
            remove.title = 'Hapus file';

            const removeIcon = document.createElement('i');
            removeIcon.className = 'fa-solid fa-xmark';
            remove.appendChild(removeIcon);

            remove.addEventListener('click', function () {
                fileInput.value = '';
                renderPreview();
            });

            // Masukkan seluruh elemen ke area preview.
            item.append(thumb, info, remove);
            preview.appendChild(item);
            preview.style.display = 'flex';
        }

        // Jalankan preview saat pengguna memilih file.
        fileInput.addEventListener('change', renderPreview);
    }
    
    // =========================================================
    // MODAL KONFIRMASI KIRIM BUKTI PENANGANAN PETUGAS
    // =========================================================
    const btnKirim = document.getElementById('btn-kirim-bukti');
    const overlay = document.getElementById('confirmOverlay');
    const btnBatal = document.getElementById('btn-batal-kirim');
    const btnKonfirmasi = document.getElementById('btn-konfirmasi-kirim');

    if (!btnKirim || !overlay || !btnBatal || !btnKonfirmasi) {
        return;
    }

    // Ganti nama variabel form menjadi formBukti
    const formBukti = btnKirim.closest('form');

    if (!formBukti) {
        return;
    }

    let sedangMengirim = false;

    function bukaModal() {
        overlay.classList.add('show');
        btnBatal.focus();
    }

    function tutupModal() {
        overlay.classList.remove('show');
        btnKirim.focus();
    }

    btnKirim.addEventListener('click', function (event) {
        // Jalankan validasi HTML form terlebih dahulu.
        if (!formBukti.checkValidity()) {
            formBukti.reportValidity();
            return;
        }

        event.preventDefault();
        bukaModal();
    });

    btnBatal.addEventListener('click', tutupModal);

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) {
            tutupModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            overlay.classList.contains('show')
        ) {
            tutupModal();
        }
    });

    btnKonfirmasi.addEventListener('click', function () {
        if (sedangMengirim) {
            return;
        }

        sedangMengirim = true;
        btnKonfirmasi.disabled = true;
        btnKonfirmasi.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';

        // Kirim form tanpa memicu event submit berulang.
        HTMLFormElement.prototype.submit.call(formBukti);
    });
});

// =========================================================
// TAMPILKAN / SEMBUNYIKAN PASSWORD
// =========================================================
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button ? button.querySelector('i') : null;

    if (!input) return;

    if (input.type === 'password') {
        input.type = 'text';

        if (icon) {
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }

        button.setAttribute('aria-label', 'Sembunyikan password');
    } else {
        input.type = 'password';

        if (icon) {
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }

        button.setAttribute('aria-label', 'Tampilkan password');
    }
}