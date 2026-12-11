@extends('layouts.frontend')
@section('title', 'Edit Profil')
@section('content')
<div class="frontend-report-header"></div>
    <section class="judul-halaman">
        <div class="container">
            <div class="subtitle">Profil</div>
            <h1>Edit <span>Profil</span></h1>
            <div class="garis">
                <span></span>
            </div>
            <p>Perbarui informasi profil dan data akun Anda.</p>
        </div>
    </section>
    <div class="edit-profile-page">
        <div class="edit-profile-card">
            <form action="{{ route('masyarakat.profile.update') }}" method="POST" enctype="multipart/form-data" class="edit-profile-form">
                @csrf
                @method('PUT')
                <div class="edit-profile-photo">
                    {{-- FOTO --}}
                    <div class="edit-profile-preview">
                        @if($user->profil && $user->profil->foto)
                            <img src="{{ asset('storage/' . $user->profil->foto) }}" alt="Foto Profil" id="profilePreview">
                        @else
                            <div class="edit-profile-placeholder" id="profilePlaceholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <img src="" alt="Preview Foto" id="profilePreview" style="display: none;">
                        @endif
                    </div>
                    {{-- UPLOAD FOTO --}}
                    <div class="edit-profile-upload">
                        <label for="foto" class="edit-profile-upload-button"><i class="bi bi-cloud-arrow-up-fill"></i>Pilih Foto</label>
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
                        <div class="edit-profile-upload-info">
                            <i class="bi bi-info-circle"></i>
                            <span>JPG, JPEG, PNG, atau WEBP<br>Maksimal 2 MB</span>
                        </div>
                        @error('foto')
                            <small class="edit-profile-error">
                                <i class="bi bi-exclamation-circle"></i>
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>
                {{-- =====================================================
                    BAGIAN KANAN : INFORMASI PROFIL
                ====================================================== --}}

                <div class="edit-profile-info">
                    <div class="edit-profile-fields">
                        {{-- NAMA --}}
                        <div class="edit-profile-group">
                            <label for="nama">Nama Lengkap<span>*</span></label>
                            <div class="edit-profile-input">
                                <i class="bi bi-person-fill"></i>
                                <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" placeholder="Masukkan nama lengkap" required>
                            </div>
                            @error('nama')
                                <small class="edit-profile-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        {{-- EMAIL --}}
                        <div class="edit-profile-group">
                            <label for="email">Email<span>*</span></label>
                            <div class="edit-profile-input">
                                <i class="bi bi-envelope-fill"></i>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan email" required>
                            </div>
                            @error('email')
                                <small class="edit-profile-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        {{-- NOMOR HP --}}
                        <div class="edit-profile-group">
                            <label for="no_hp">Nomor HP</label>
                            <div class="edit-profile-input">
                                <i class="bi bi-phone-fill"></i>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 081234567890">
                            </div>
                            @error('no_hp')
                                <small class="edit-profile-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        <div class="edit-profile-group">
                            <label for="alamat">Alamat</label>
                            <div class="edit-profile-input">
                                <i class="bi bi-geo-alt-fill"></i>
                                <textarea
                                    id="alamat"
                                    name="alamat"
                                    placeholder="Masukkan alamat lengkap"
                                    rows="1"
                                >{{ old('alamat', $user->profil?->alamat) }}</textarea>
                            </div>

                            @error('alamat')
                                <small class="edit-profile-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                    </div>
                    {{-- BUTTON --}}
                    <div class="edit-profile-footer">
                        <a href="{{ route('masyarakat.profile.index') }}" class="edit-profile-btn edit-profile-btn-cancel">Kembali</a>
                        <button type="submit" class="edit-profile-btn edit-profile-btn-save">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
