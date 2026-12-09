
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-2">Tambah Data Layanan</h3>
    <p class="text-muted">Masukkan informasi layanan laundry baru.</p>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('layanan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan"
                           class="form-control @error('nama_layanan') is-invalid @enderror"
                           value="{{ old('nama_layanan') }}"
                           maxlength="50"
                           placeholder="Contoh: Cuci Kering"
                           required>

                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga per Kg (Rp)</label>
                    <input type="number" name="harga"
                           class="form-control @error('harga') is-invalid @enderror"
                           value="{{ old('harga') }}"
                           min="0" step="1"
                           placeholder="Contoh: 5000"
                           required>

                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimasi Pengerjaan (Hari)</label>
                    <input type="number" name="estimasi"
                           class="form-control @error('estimasi') is-invalid @enderror"
                           value="{{ old('estimasi') }}"
                           min="1" step="1"
                           placeholder="Contoh: 2"
                           required>

                    @error('estimasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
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
