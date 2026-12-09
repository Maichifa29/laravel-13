@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Transaksi Laundry</h3>
            <p class="text-muted mb-0">
                Perbarui informasi transaksi pelanggan
            </p>
        </div>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Edit --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">Form Edit Transaksi</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('transaksi.update', $transaksi->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Kode Transaksi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kode Transaksi
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ $transaksi->kode_transaksi }}"
                           readonly>
                </div>

                {{-- Pelanggan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Pelanggan
                    </label>

                    <select name="pelanggan_id"
                            class="form-select @error('pelanggan_id') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}"
                                {{ old('pelanggan_id', $transaksi->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>

                                {{ $pelanggan->kode_pelanggan }}
                                - {{ $pelanggan->nama_pelanggan }}

                            </option>
                        @endforeach

                    </select>

                    @error('pelanggan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Layanan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Jenis Layanan
                    </label>

                    <select name="layanan_id"
                            id="layanan_id"
                            class="form-select @error('layanan_id') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Layanan --</option>

                        @foreach($layanans as $layanan)
                            <option value="{{ $layanan->id }}"
                                    data-harga="{{ $layanan->harga }}"
                                {{ old('layanan_id', $transaksi->layanan_id) == $layanan->id ? 'selected' : '' }}>

                                {{ $layanan->nama_layanan }}
                                - Rp {{ number_format($layanan->harga, 0, ',', '.') }}/Kg

                            </option>
                        @endforeach

                    </select>

                    @error('layanan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Berat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Berat Laundry (Kg)
                    </label>

                    <input type="number"
                           name="berat"
                           id="berat"
                           step="0.01"
                           min="0.01"
                           class="form-control @error('berat') is-invalid @enderror"
                           value="{{ old('berat', $transaksi->berat) }}"
                           required>

                    @error('berat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Harga Per Kg (Rp)
                    </label>

                    <input type="number"
                           name="harga"
                           id="harga"
                           class="form-control"
                           value="{{ old('harga', $transaksi->harga) }}"
                           readonly>
                </div>

                {{-- Total Harga --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Total Harga (Rp)
                    </label>

                    <input type="number"
                           name="total_harga"
                           id="total_harga"
                           class="form-control fw-bold text-primary"
                           value="{{ old('total_harga', $transaksi->total_harga) }}"
                           readonly>
                </div>

                {{-- Tanggal Masuk --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tanggal Masuk
                    </label>

                    <input type="date"
                           name="tanggal_masuk"
                           class="form-control"
                           value="{{ old('tanggal_masuk', $transaksi->tanggal_masuk ? \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('Y-m-d') : '') }}"
                           required>
                </div>

                {{-- Tanggal Selesai --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Tanggal Selesai
                    </label>

                    <input type="date"
       name="tanggal_selesai"
       class="form-control"
       value="{{ old('tanggal_selesai', $transaksi->tanggal_selesai ? $transaksi->tanggal_selesai->format('Y-m-d') : '') }}">
                </div>

                {{-- Status --}}
               <div class="mb-3">
    <label class="form-label fw-semibold">
        Status Transaksi
    </label>

    <select name="status_transaksi" class="form-select" required>

        @foreach([
            'Menunggu',
            'Diproses',
            'Dicuci',
            'Disetrika',
            'Siap Diambil',
            'Selesai',
            'Dibatalkan'
        ] as $status)

            <option value="{{ $status }}"
                {{ old('status_transaksi', $transaksi->status_transaksi) == $status ? 'selected' : '' }}>
                {{ $status }}
            </option>

        @endforeach

    </select>
</div>

                {{-- Catatan --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Catatan
                    </label>

                    <textarea name="catatan"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan catatan transaksi">{{ old('catatan', $transaksi->catatan) }}</textarea>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('transaksi.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- Hitung Otomatis Harga --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const layanan = document.getElementById('layanan_id');
    const berat = document.getElementById('berat');
    const harga = document.getElementById('harga');
    const total = document.getElementById('total_harga');

    function hitungTotal() {

        const pilihan = layanan.options[layanan.selectedIndex];

        const hargaLayanan = parseFloat(
            pilihan?.dataset.harga || 0
        );

        const jumlahBerat = parseFloat(berat.value || 0);

        harga.value = hargaLayanan;

        total.value = (hargaLayanan * jumlahBerat).toFixed(2);
    }

    layanan.addEventListener('change', hitungTotal);
    berat.addEventListener('input', hitungTotal);

    hitungTotal();

});

});
</script>

@endsection
