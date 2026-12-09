
@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-heading', 'Edit Pelanggan')

@section('content')

<div class="content-card">

    <h5 class="fw-bold mb-4">Form Edit Pelanggan</h5>

    {{-- Menampilkan pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Kode Pelanggan --}}
        <div class="mb-3">
            <label class="form-label">Kode Pelanggan</label>
            <input
                type="text"
                class="form-control"
                value="{{ $pelanggan->kode_pelanggan }}"
                disabled>
        </div>

        {{-- Nama Pelanggan --}}
        <div class="mb-3">
            <label class="form-label">Nama Pelanggan</label>
            <input
                type="text"
                name="nama_pelanggan"
                class="form-control"
                value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                placeholder="Masukkan nama pelanggan"
                maxlength="50"
                required>
            <small class="text-muted">
                Maksimal 50 karakter.
            </small>
        </div>

        {{-- Jenis Kelamin --}}
        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>

            <select name="jenis_kelamin" class="form-select" required>

                <option value="">-- Pilih Jenis Kelamin --</option>

                <option value="Laki-laki"
                    {{ old('jenis_kelamin', $pelanggan->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    {{ old('jenis_kelamin', $pelanggan->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>

            </select>
        </div>

        {{-- Nomor Telepon --}}
        <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>

            <input
                type="text"
                name="no_telepon"
                class="form-control"
                value="{{ old('no_telepon', $pelanggan->no_telepon) }}"
                placeholder="Contoh: 08123456789"
                maxlength="13"
                inputmode="numeric"
                pattern="[0-9]{1,13}"
                title="Nomor telepon maksimal 13 digit"
                required>

            <small class="text-muted">
                Maksimal 13 digit angka.
            </small>
        </div>

        {{-- Alamat --}}
        <div class="mb-4">
            <label class="form-label">Alamat</label>

            <textarea
                name="alamat"
                class="form-control"
                rows="3"
                placeholder="Masukkan alamat pelanggan">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update Pelanggan
        </button>

        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
