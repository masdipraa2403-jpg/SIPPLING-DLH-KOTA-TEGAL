@extends('layouts.backend')

@section('title', 'Edit Profil')

@section('content')

<div class="edit-profile-page">
    <div class="edit-profile-header">
        <div class="breadcrumb">
            <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('superadmin.profile.index') }}">Profil Saya</a>
            <i class="bi bi-chevron-right"></i>
            <span>Edit Profil</span>
        </div>
    </div>


<div class="edit-profile-card">

    {{-- HEADER --}}
    <div class="edit-profile-card-header">
        <div class="edit-profile-title-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h2>Edit Profil</h2>
            <p>Perbarui informasi profil dan data akun Anda.</p>
        </div>
    </div>

    <form action="{{ route('superadmin.profile.update') }}" method="POST" enctype="multipart/form-data" class="edit-profile-form">
        @csrf
        @method('PUT')

        {{-- FOTO PROFIL --}}
        <div class="edit-form-section">

            <div class="profile-upload-box">
                <div class="profile-upload-preview">
                    @if($user->profil && $user->profil->foto)
                        <img src="{{ asset('storage/' . $user->profil->foto) }}" alt="Foto Profil">
                    @else
                        <div class="profile-upload-placeholder">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    @endif
                </div>

                <div class="profile-upload-content">
                    <label for="foto" class="upload-button">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                        Pilih Foto
                    </label>

                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">

                    <div class="upload-info">
                        <i class="bi bi-info-circle"></i>
                        <span>JPG, JPEG, PNG, atau WEBP • Maksimal 2 MB</span>
                    </div>

                    @error('foto')
                        <small class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>
            </div>
        </div>

        {{-- INFORMASI PRIBADI --}}
        <div class="edit-form-section">

            <div class="edit-form-grid">

                {{-- NAMA --}}
                <div class="form-group">
                    <label for="nama">
                        Nama Lengkap
                        <span>*</span>
                    </label>

                    <div class="input-wrapper">
                        <i class="bi bi-person-fill"></i>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $user->nama) }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    @error('nama')
                        <small class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="form-group">
                    <label for="email">
                        Email
                        <span>*</span>
                    </label>

                    <div class="input-wrapper">
                        <i class="bi bi-envelope-fill"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan email"
                            required
                        >
                    </div>

                    @error('email')
                        <small class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- NOMOR HP --}}
                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>

                    <div class="input-wrapper">
                        <i class="bi bi-phone-fill"></i>
                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp', $user->no_hp) }}"
                            placeholder="Contoh: 081234567890"
                        >
                    </div>

                    @error('no_hp')
                        <small class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                {{-- PROFESI --}}
                <div class="form-group">
                    <label for="profesi">Profesi</label>

                    <div class="input-wrapper">
                        <i class="bi bi-briefcase-fill"></i>
                        <input
                            type="text"
                            id="profesi"
                            name="profesi"
                            value="{{ old('profesi', $user->profil->profesi ?? '') }}"
                            placeholder="Masukkan profesi"
                        >
                    </div>

                    @error('profesi')
                        <small class="form-error">
                            <i class="bi bi-exclamation-circle"></i>
                            {{ $message }}
                        </small>
                    @enderror
                </div>

            </div>
        </div>

        {{-- FOOTER --}}
        <div class="edit-form-footer">
            <a href="{{ route('superadmin.profile.index') }}" class="edit-btn cancel">
                Kembali
            </a>

            <button type="submit" class="edit-btn save">
                Simpan
            </button>
        </div>

    </form>
</div>


</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fotoInput = document.getElementById('foto');
    const previewContainer = document.querySelector('.profile-upload-preview');

    if (!fotoInput || !previewContainer) return;

    fotoInput.addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) return;

        // Pastikan file adalah gambar
        if (!file.type.startsWith('image/')) {
            alert('File yang dipilih harus berupa gambar.');
            fotoInput.value = '';
            return;
        }

        // Maksimal 2 MB
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            fotoInput.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            previewContainer.innerHTML = `
                <img src="${e.target.result}" alt="Preview Foto Profil">
            `;
        };

        reader.readAsDataURL(file);
    });
});
</script>

@endsection
