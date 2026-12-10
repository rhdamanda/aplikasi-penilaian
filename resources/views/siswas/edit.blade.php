@extends('layouts.app')

@section('title', 'Edit Siswa')

@push('styles')
<style>
    .siswa-banner-ncp {
        background-color: #123458;
        color: #F7F6E5;
        border: 1.5px solid #0b223a;
        border-bottom: 4px solid #F472B6;
        border-radius: 18px;
        padding: 18px 22px;
        box-shadow: 0 12px 26px rgba(18, 52, 88, 0.1);
    }

    .siswa-pill-ncp {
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

    .siswa-card-ncp {
        background-color: #FFFDF7;
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(18, 52, 88, 0.06);
    }

    .siswa-card-header-navy {
        background-color: #123458 !important;
        color: #F7F6E5 !important;
        border-bottom: 3px solid #F472B6 !important;
        padding: 13px 20px;
        font-weight: 700;
        font-size: 0.96rem;
    }

    .siswa-label-ncp {
        color: #123458;
        font-weight: 700;
        font-size: 0.88rem;
        margin-bottom: 6px;
    }

    .siswa-input-ncp {
        background-color: #FFFFFF;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        padding: 10px 14px;
        color: #123458;
        font-size: 0.95rem;
    }

    .siswa-input-ncp:focus {
        border-color: #DB2777;
        box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.14);
    }

    .btn-kembali-siswa {
        background-color: #F7F6E5;
        color: #123458;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 18px;
        transition: all 0.15s ease;
    }

    .btn-kembali-siswa:hover {
        background-color: #FCE7F3;
        color: #9D174D;
        border-color: #F472B6;
    }

    .btn-update-siswa {
        background-color: #123458;
        color: #F7F6E5;
        border: none;
        border-bottom: 3px solid #F472B6;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 20px;
        transition: all 0.15s ease;
    }

    .btn-update-siswa:hover {
        background-color: #1d4975;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="siswa-banner-ncp d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <span class="siswa-pill-ncp mb-2">
            <i class="bi bi-pencil-square"></i>
            Data Siswa
        </span>
        <h3 class="mb-0 fw-bold text-white">Edit Data Siswa</h3>
        <small style="color: rgba(247, 246, 229, 0.84);">Perbarui NIS, nama siswa, atau kelas</small>
    </div>

    <a href="{{ route('siswas.index') }}" class="btn btn-outline-light btn-sm fw-semibold rounded-3 px-3 py-2">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 border-0 shadow-sm mb-4">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="siswa-card-ncp">
    <div class="siswa-card-header-navy">
        Formulir Edit Data Siswa
    </div>

    <div class="p-4">
        <form action="{{ route('siswas.update', $siswa->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nis" class="form-label siswa-label-ncp">NIS</label>
                <input
                    type="text"
                    name="nis"
                    id="nis"
                    class="form-control siswa-input-ncp @error('nis') is-invalid @enderror"
                    value="{{ old('nis', $siswa->nis) }}"
                    autocomplete="off"
                    required
                >
                @error('nis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_siswa" class="form-label siswa-label-ncp">Nama Siswa</label>
                <input
                    type="text"
                    name="nama_siswa"
                    id="nama_siswa"
                    class="form-control siswa-input-ncp @error('nama_siswa') is-invalid @enderror"
                    value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                    autocomplete="off"
                    required
                >
                @error('nama_siswa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="kelas" class="form-label siswa-label-ncp">Kelas</label>
                <input
                    type="text"
                    name="kelas"
                    id="kelas"
                    class="form-control siswa-input-ncp @error('kelas') is-invalid @enderror"
                    value="{{ old('kelas', $siswa->kelas) }}"
                    autocomplete="off"
                    required
                >
                @error('kelas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('siswas.index') }}" class="btn btn-kembali-siswa">Batal</a>
                <button type="submit" class="btn btn-update-siswa">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection