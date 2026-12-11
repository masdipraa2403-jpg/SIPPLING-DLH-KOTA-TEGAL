@extends('layouts.backend')

@section('title', 'Edit Pengguna')

@section('content')
<div class="page-container">

    <div class="page-header">
        <div>
            <div class="breadcrumb">
                <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('superadmin.users.index') }}">Data Pengguna</a>
                <i class="bi bi-chevron-right"></i>
                <span>Edit</span>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-header">
            <div class="form-header-icon"><i class="bi bi-person-fill"></i></div>
            <div>
                <h2 class="page-title">Edit Pengguna</h2>
                <p class="page-subtitle">Perbarui data akun pengguna sistem SIPLING.</p>
            </div>
        </div>

        <form action="{{ route('superadmin.users.update', $user->id) }}" method="POST" class="form-content">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Lengkap <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-person"></i>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" placeholder="Masukkan nama lengkap" maxlength="255" required autofocus>
                </div>
                @error('nama')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan alamat email" maxlength="255" required>
                </div>
                @error('email')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">Role <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-shield-check"></i>
                    <select id="role" name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="SuperAdmin" {{ old('role', $user->role) == 'SuperAdmin' ? 'selected' : '' }}>SuperAdmin</option>
                        <option value="KepalaBidang" {{ old('role', $user->role) == 'KepalaBidang' ? 'selected' : '' }}>Kepala Bidang</option>
                        <option value="AdminBidang" {{ old('role', $user->role) == 'AdminBidang' ? 'selected' : '' }}>Admin Bidang</option>
                        <option value="Petugas" {{ old('role', $user->role) == 'Petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="Masyarakat" {{ old('role', $user->role) == 'Masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                    </select>
                </div>
                @error('role')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group" id="bidang-group">
                <label for="bidang_id">Bidang</label>
                <div class="input-wrapper">
                    <i class="bi bi-diagram-3"></i>
                    <select id="bidang_id" name="bidang_id">
                        <option value="">Pilih Bidang</option>
                        @foreach ($bidangs as $bidang)
                            <option value="{{ $bidang->id }}" {{ old('bidang_id', $user->bidang_id) == $bidang->id ? 'selected' : '' }}>{{ $bidang->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>
                @error('bidang_id')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status <span>*</span></label>
                <div class="input-wrapper">
                    <i class="bi bi-toggle-on"></i>
                    <select id="status" name="status" required>
                        <option value="aktif" {{ old('status', $user->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $user->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                @error('status')
                    <small class="form-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</small>
                @enderror
            </div>

            <div class="form-footer">
                <a href="{{ route('superadmin.users.index') }}" class="btn btn-secondary">Kembali</a>
                <form action="{{ route('superadmin.users.reset-password', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mereset password pengguna ini menjadi 12345678?')">
                    @csrf
                    <button type="submit" class="btn btn-warning">Reset Password</button>
                </form>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const role = document.getElementById('role');
    const bidangGroup = document.getElementById('bidang-group');
    const bidang = document.getElementById('bidang_id');

    function toggleBidang() {
        if (role.value === 'Masyarakat') {
            bidangGroup.style.display = 'none';
            bidang.value = '';
        } else {
            bidangGroup.style.display = 'block';
        }
    }

    toggleBidang();
    role.addEventListener('change', toggleBidang);
});
</script>

@endsection
