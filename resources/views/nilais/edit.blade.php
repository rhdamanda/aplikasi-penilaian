@extends('layouts.app')

@section('title', 'Edit Nilai')

@push('styles')
<style>
    .nilai-edit-banner-ncp {
        background-color: #123458;
        color: #F7F6E5;
        border: 1.5px solid #0b223a;
        border-bottom: 4px solid #F472B6;
        border-radius: 18px;
        padding: 18px 22px;
        box-shadow: 0 12px 26px rgba(18, 52, 88, 0.1);
    }

    .nilai-edit-pill-ncp {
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

    .nilai-edit-card-ncp {
        background-color: #FFFDF7;
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(18, 52, 88, 0.06);
    }

    .nilai-edit-card-header-navy {
        background-color: #123458 !important;
        color: #F7F6E5 !important;
        border-bottom: 3px solid #F472B6 !important;
        padding: 13px 20px;
        font-weight: 700;
        font-size: 0.96rem;
    }

    .nilai-edit-label-ncp {
        color: #123458;
        font-weight: 700;
        font-size: 0.88rem;
        margin-bottom: 6px;
    }

    .nilai-edit-input-ncp,
    .nilai-edit-select-ncp {
        background-color: #FFFFFF;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        padding: 10px 14px;
        color: #123458;
        font-size: 0.95rem;
    }

    .nilai-edit-input-ncp:focus,
    .nilai-edit-select-ncp:focus {
        border-color: #DB2777;
        box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.14);
    }

    .bobot-badge-pink {
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1px solid #F472B6;
        font-weight: 800;
    }

    .bobot-badge-navy {
        background-color: #123458;
        color: #F7F6E5;
        border: 1px solid #F472B6;
        font-weight: 800;
    }

    .lampiran-box-ncp {
        background-color: #F7F6E5;
        border: 1.5px solid #DFDAA8;
        border-radius: 12px;
        padding: 12px 16px;
    }

    .preview-box-ncp {
        background-color: #F7F6E5;
        border: 1.5px solid #DFDAA8;
        border-left: 5px solid #DB2777;
        border-radius: 14px;
        padding: 16px 20px;
    }

    .btn-kembali-nilai {
        background-color: #F7F6E5;
        color: #123458;
        border: 1.5px solid #DFDAA8;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 18px;
        transition: all 0.15s ease;
    }

    .btn-kembali-nilai:hover {
        background-color: #FCE7F3;
        color: #9D174D;
        border-color: #F472B6;
    }

    .btn-update-nilai {
        background-color: #123458;
        color: #F7F6E5;
        border: none;
        border-bottom: 3px solid #F472B6;
        border-radius: 10px;
        font-weight: 700;
        padding: 8px 20px;
        transition: all 0.15s ease;
    }

    .btn-update-nilai:hover {
        background-color: #1d4975;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<div class="nilai-edit-banner-ncp d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <span class="nilai-edit-pill-ncp mb-2">
            <i class="bi bi-pencil-square"></i>
            Input & Rekap Nilai
        </span>
        <h4 class="mb-0 fw-bold text-white">Edit Nilai Siswa</h4>
        <small style="color: rgba(247, 246, 229, 0.84);">
            Nilai akhir & status dihitung dari 30% Tugas + 30% UTS + 40% UAS
        </small>
    </div>

    <a href="{{ route('nilais.index') }}" class="btn btn-outline-light btn-sm fw-semibold rounded-3 px-3 py-2">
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

<div class="nilai-edit-card-ncp">
    <div class="nilai-edit-card-header-navy">
        Formulir Edit Komponen Nilai
    </div>

    <div class="p-4">
        <form action="{{ route('nilais.update', $nilai) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="siswa_id" class="form-label nilai-edit-label-ncp">Siswa</label>
                <select name="siswa_id" id="siswa_id" class="form-select nilai-edit-select-ncp @error('siswa_id') is-invalid @enderror" required>
                    @foreach ($siswas as $siswa)
                        <option value="{{ $siswa->id }}" @selected(old('siswa_id', $nilai->siswa_id) == $siswa->id)>
                            {{ $siswa->nis }} - {{ $siswa->nama_siswa }} ({{ $siswa->kelas }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="mata_pelajaran_id" class="form-label nilai-edit-label-ncp">Mata Pelajaran</label>
                <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select nilai-edit-select-ncp @error('mata_pelajaran_id') is-invalid @enderror" required>
                    @foreach ($mataPelajarans as $mapel)
                        <option
                            value="{{ $mapel->id }}"
                            data-kkm="{{ $mapel->kkm }}"
                            @selected(old('mata_pelajaran_id', $nilai->mata_pelajaran_id) == $mapel->id)
                        >
                            {{ $mapel->nama_mapel }} (KKM: {{ number_format($mapel->kkm, 0) }})
                        </option>
                    @endforeach
                </select>
                @error('mata_pelajaran_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="tugas" class="form-label nilai-edit-label-ncp mb-0">Nilai Tugas (0–100)</label>
                        <span class="badge rounded-pill px-2 py-1 bobot-badge-pink">30%</span>
                    </div>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="100"
                        name="tugas"
                        id="tugas"
                        class="form-control nilai-edit-input-ncp @error('tugas') is-invalid @enderror"
                        value="{{ old('tugas', $nilai->tugas) }}"
                        autocomplete="off"
                        required
                    >
                    <small class="d-block mt-1" style="color: #5A6B7C;">
                        Hasil 30%: <strong id="kontribusiTugas">0.00</strong>
                    </small>
                    @error('tugas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="uts" class="form-label nilai-edit-label-ncp mb-0">Nilai UTS (0–100)</label>
                        <span class="badge rounded-pill px-2 py-1 bobot-badge-pink">30%</span>
                    </div>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="100"
                        name="uts"
                        id="uts"
                        class="form-control nilai-edit-input-ncp @error('uts') is-invalid @enderror"
                        value="{{ old('uts', $nilai->uts) }}"
                        autocomplete="off"
                        required
                    >
                    <small class="d-block mt-1" style="color: #5A6B7C;">
                        Hasil 30%: <strong id="kontribusiUts">0.00</strong>
                    </small>
                    @error('uts')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="uas" class="form-label nilai-edit-label-ncp mb-0">Nilai UAS (0–100)</label>
                        <span class="badge rounded-pill px-2 py-1 bobot-badge-navy">40%</span>
                    </div>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        max="100"
                        name="uas"
                        id="uas"
                        class="form-control nilai-edit-input-ncp @error('uas') is-invalid @enderror"
                        value="{{ old('uas', $nilai->uas) }}"
                        autocomplete="off"
                        required
                    >
                    <small class="d-block mt-1" style="color: #5A6B7C;">
                        Hasil 40%: <strong id="kontribusiUas">0.00</strong>
                    </small>
                    @error('uas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="lampiran" class="form-label nilai-edit-label-ncp">
                    Ganti / Unggah Lampiran (Opsional: PDF, JPG, PNG, DOC, DOCX - Maks 2MB)
                </label>
                <input
                    type="file"
                    name="lampiran"
                    id="lampiran"
                    class="form-control nilai-edit-input-ncp @error('lampiran') is-invalid @enderror"
                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                >
                @error('lampiran')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($nilai->lampiran)
                    <div class="lampiran-box-ncp mt-2">
                        <div class="small fw-semibold" style="color: #123458;">
                            Lampiran saat ini:
                            <a href="{{ asset('storage/' . $nilai->lampiran) }}" target="_blank" style="color: #DB2777; font-weight: 700;">
                                Lihat File
                            </a>
                        </div>
                        <div class="form-check mt-2">
                            <input
                                class="form-check-input @error('hapus_lampiran') is-invalid @enderror"
                                type="checkbox"
                                name="hapus_lampiran"
                                id="hapus_lampiran"
                                value="1"
                                @checked(old('hapus_lampiran'))
                            >
                            <label class="form-check-label text-danger fw-semibold" for="hapus_lampiran">
                                Hapus file lampiran saat ini
                            </label>
                            @error('hapus_lampiran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @endif
            </div>

            <div class="preview-box-ncp d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div>
                    <div class="small fw-bold" style="color: #5A6B7C;">
                        Perkiraan Nilai Akhir (Tugas 30% + UTS 30% + UAS 40%)
                    </div>
                    <div id="liveNilaiAkhir" class="fs-4 fw-bold" style="color: #123458;">0.00</div>
                </div>
                <div class="text-sm-end">
                    <div class="small fw-bold mb-1" style="color: #5A6B7C;">Perkiraan Status</div>
                    <span id="liveStatusBadge" class="badge rounded-pill px-3 py-2" style="background-color: #FCE7F3; color: #9D174D;">
                        Remedial
                    </span>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('nilais.index') }}" class="btn btn-kembali-nilai">Batal</a>
                <button type="submit" class="btn btn-update-nilai">Update Nilai</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tugasEl = document.getElementById('tugas');
        const utsEl = document.getElementById('uts');
        const uasEl = document.getElementById('uas');
        const mapelEl = document.getElementById('mata_pelajaran_id');

        const kTugasEl = document.getElementById('kontribusiTugas');
        const kUtsEl = document.getElementById('kontribusiUts');
        const kUasEl = document.getElementById('kontribusiUas');

        const akhirText = document.getElementById('liveNilaiAkhir');
        const statusBadge = document.getElementById('liveStatusBadge');

        function hitungPratinjau() {
            const t = parseFloat(tugasEl?.value) || 0;
            const uts = parseFloat(utsEl?.value) || 0;
            const uas = parseFloat(uasEl?.value) || 0;

            const hasilTugas = t * 0.30;
            const hasilUts = uts * 0.30;
            const hasilUas = uas * 0.40;
            const nilaiAkhir = hasilTugas + hasilUts + hasilUas;

            if (kTugasEl) kTugasEl.textContent = hasilTugas.toFixed(2);
            if (kUtsEl) kUtsEl.textContent = hasilUts.toFixed(2);
            if (kUasEl) kUasEl.textContent = hasilUas.toFixed(2);

            const selectedOpt = mapelEl?.options[mapelEl.selectedIndex];
            const kkm = parseFloat(selectedOpt?.getAttribute('data-kkm')) || 75;

            if (akhirText) akhirText.textContent = nilaiAkhir.toFixed(2);

            if (statusBadge) {
                const tuntas = nilaiAkhir >= kkm;
                statusBadge.textContent = tuntas ? 'Tuntas' : 'Remedial';
                statusBadge.style.backgroundColor = tuntas ? '#DCFCE7' : '#FCE7F3';
                statusBadge.style.color = tuntas ? '#166534' : '#9D174D';
            }
        }

        [tugasEl, utsEl, uasEl, mapelEl].forEach(function (el) {
            if (el) {
                el.addEventListener('input', hitungPratinjau);
                el.addEventListener('change', hitungPratinjau);
            }
        });

        hitungPratinjau();
    })();
</script>
@endpush