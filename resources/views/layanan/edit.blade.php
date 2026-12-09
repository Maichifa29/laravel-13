
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-2">Edit Data Layanan</h3>
    <p class="text-muted">Perbarui informasi layanan laundry.</p>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('layanan.update', $layanan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Layanan</label>
                    <input type="text" class="form-control"
                           value="{{ $layanan->kode_layanan }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan"
                           class="form-control @error('nama_layanan') is-invalid @enderror"
                           value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
                           maxlength="50" required>

                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga per Kg (Rp)</label>
                    <input type="number" name="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga', $layanan->harga) }}"
                           min="0" step="1" required>

                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimasi Pengerjaan (Hari)</label>
                    <input type="number" name="estimasi"
                           class="form-control @error('estimasi') is-invalid @enderror"
                           value="{{ old('estimasi', $layanan->estimasi) }}"
                           min="1" step="1" required>

                    @error('estimasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('layanan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
