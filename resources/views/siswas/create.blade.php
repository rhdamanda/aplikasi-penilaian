@extends('layouts.app')

@section('title', 'Tambah Data Siswa')

@push('styles')
<style>
    .form-banner-ncp {
        background-color: #123458;
        color: #F7F6E5;
        border: 1.5px solid #0b223a;
        border-bottom: 4px solid #F472B6;
        border-radius: 18px;
        padding: 20px 24px;
        box-shadow: 0 12px 26px rgba(18, 52, 88, 0.1);
    }

    .form-pill-ncp {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #FCE7F3;
        color: #9D174D;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.35px;
    }

    .form-card-ncp {
        background-color: #FFFDF7;
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(18, 52, 88, 0.06);
    }

    .form-card-header-navy {
        background-color: #123458;
        color: #F7F6E5;
        border-bottom: 3px solid #F472B6;
        padding: 13px 20px;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .form-label-ncp {
        color: #123458;
        font-weight: 700;
        font-size: 0.86rem;
        margin-bottom: 6px;
    }

    .form-control-ncp {
        background-color: #FFFFFF;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        padding: 10px 14px;
        color: #123458;
        font-size: 0.92rem;
    }

    .form-control-ncp:focus {
        border-color: #DB2777;
        box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.14);
    }

    .btn-simpan-ncp {
        background-color: #123458;
        color: #F7F6E5;
        border: none;
        border-bottom: 3px solid #F472B6;
        border-radius: 10px;
        font-weight: 700;
        padding: 9px 20px;
        transition: all 0.15s ease;
    }

    .btn-simpan-ncp:hover {
        background-color: #1d4975;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .btn-batal-ncp {
        background-color: #F7F6E5;
        color: #123458;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        font-weight: 700;
        padding: 9px 18px;
    }

    .btn-batal-ncp:hover {
        background-color: #FCE7F3;
        color: #9D174D;
        border-color: #F472B6;
    }
</style>
@endpush

@section('content')
<div class="form-banner-ncp d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <span class="form-pill-ncp mb-2">
            <i class="bi bi-person-plus-fill"></i>
            Data Siswa
        </span>
        <h4 class="mb-0 fw-bold text-white">Tambah Data Siswa</h4>
        <small style="color: rgba(247, 246, 229, 0.84);">Masukkan NIS, nama lengkap siswa, dan kelas</small>
    </div>

    <a href="{{ route('siswas.index') }}" class="btn btn-outline-light btn-sm fw-semibold rounded-3 px-3 py-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="form-card-ncp">
    <div class="form-card-header-navy">
        <i class="bi bi-card-list me-2" style="color: #F9A8D4;"></i>Formulir Identitas Siswa
    </div>

    <div class="p-4">
        <form method="POST" action="{{ route('siswas.store') }}">
            @csrf

            <div class="mb-3">
                <label for="nis" class="form-label form-label-ncp">NIS</label>
                <input
                    id="nis"
                    type="text"
                    name="nis"
                    value="{{ old('nis') }}"
                    class="form-control form-control-ncp @error('nis') is-invalid @enderror"
                    placeholder="Contoh: 123456"
                    required
                >
                @error('nis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_siswa" class="form-label form-label-ncp">Nama Siswa</label>
                <input
                    id="nama_siswa"
                    type="text"
                    name="nama_siswa"
                    value="{{ old('nama_siswa') }}"
                    class="form-control form-control-ncp @error('nama_siswa') is-invalid @enderror"
                    placeholder="Masukkan nama lengkap siswa"
                    required
                >
                @error('nama_siswa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="kelas" class="form-label form-label-ncp">Kelas</label>
                <input
                    id="kelas"
                    type="text"
                    name="kelas"
                    value="{{ old('kelas') }}"
                    class="form-control form-control-ncp @error('kelas') is-invalid @enderror"
                    placeholder="Contoh: VII A"
                    required
                >
                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-simpan-ncp">
                    <i class="bi bi-check-lg me-1"></i> Simpan Data Siswa
                </button>
                <a href="{{ route('siswas.index') }}" class="btn btn-batal-ncp">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection