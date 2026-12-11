@extends('layouts.backend')

@section('title', 'Tambah Bidang')

@section('content')

<div class="page-container">

    <div class="page-header">

        <div>

            <div class="breadcrumb">

                <a href="{{ route('superadmin.dashboard') }}">
                    Dashboard
                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="{{ route('superadmin.bidang.index') }}">
                    Data Bidang
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>
                    Tambah
                </span>

            </div>

        </div>

    </div>


    <div class="form-card">

        <div class="form-card-header">

            <div class="form-header-icon">
                <i class="bi bi-diagram-3-fill"></i>
            </div>

            <div>

                <h2 class="page-title">
                Tambah Bidang
            </h2>

            <p class="page-subtitle">
                Tambahkan data bidang baru ke dalam sistem SIPLING.
            </p>

            </div>

        </div>


        <form
            action="{{ route('superadmin.bidang.store') }}"
            method="POST"
            class="form-content"
        >

            @csrf

            <div class="form-group">

                <label for="nama_bidang">
                    Nama Bidang
                    <span>*</span>
                </label>

                <div class="input-wrapper">

                    <i class="bi bi-diagram-3"></i>

                    <input
                        type="text"
                        id="nama_bidang"
                        name="nama_bidang"
                        value="{{ old('nama_bidang') }}"
                        placeholder="Masukkan nama bidang"
                        maxlength="50"
                        required
                        autofocus
                    >

                </div>

                @error('nama_bidang')
                    <small class="form-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $message }}
                    </small>
                @enderror

            </div>


            <div class="form-group">

                <label for="deskripsi_bidang">
                    Deskripsi Bidang
                </label>

                <textarea
                    id="deskripsi_bidang"
                    name="deskripsi_bidang"
                    rows="5"
                    placeholder="Masukkan deskripsi bidang..."
                >{{ old('deskripsi_bidang') }}</textarea>

                @error('deskripsi_bidang')
                    <small class="form-error">
                        <i class="bi bi-exclamation-circle"></i>
                        {{ $message }}
                    </small>
                @enderror

            </div>


            <div class="form-footer">

                <a
                    href="{{ route('superadmin.bidang.index') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection