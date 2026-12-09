
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Tambah Transaksi Laundry</h3>
            <p class="text-muted mb-0">Masukkan data pesanan laundry pelanggan.</p>
        </div>

        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pelanggan</label>
                        <select name="pelanggan_id" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggans as $pelanggan)
                                <option value="{{ $pelanggan->id }}"
                                    {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                                    {{ $pelanggan->kode_pelanggan }} -
                                    {{ $pelanggan->nama_pelanggan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Layanan Laundry</label>
                        <select name="layanan_id" id="layanan_id"
                                class="form-select" required>
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($layanans as $layanan)
                                <option value="{{ $layanan->id }}"
                                    data-harga="{{ $layanan->harga }}"
                                    {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                                    {{ $layanan->nama_layanan }}
                                    - Rp {{ number_format($layanan->harga, 0, ',', '.') }}/kg
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Berat Cucian (Kg)</label>
                        <input type="number" name="berat" id="berat"
                               class="form-control" step="0.01" min="0.01"
                               value="{{ old('berat') }}"
                               placeholder="Contoh: 5.5" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk"
                               class="form-control"
                               value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai"
                               class="form-control"
                               value="{{ old('tanggal_selesai') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Status Transaksi</label>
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
                                    {{ old('status_transaksi', 'Menunggu') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-semibold">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3"
                                  placeholder="Catatan tambahan, misalnya pakaian khusus...">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between">
                                <span>Estimasi Total Harga</span>
                                <strong id="total_harga">Rp 0</strong>
                            </div>
                            <small class="text-muted">
                                Total dihitung berdasarkan berat dikalikan harga layanan per kilogram.
                            </small>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('transaksi.index') }}"
                       class="btn btn-light border">Batal</a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Transaksi
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const layanan = document.getElementById('layanan_id');
    const berat = document.getElementById('berat');
    const total = document.getElementById('total_harga');

    function hitungTotal() {
        const harga = Number(
            layanan.options[layanan.selectedIndex]?.dataset.harga || 0
        );

        const jumlahBerat = Number(berat.value || 0);
        const hasil = harga * jumlahBerat;

        total.textContent = 'Rp ' + Math.round(hasil).toLocaleString('id-ID');
    }

    layanan.addEventListener('change', hitungTotal);
    berat.addEventListener('input', hitungTotal);

    hitungTotal();
});
</script>
@endsection
