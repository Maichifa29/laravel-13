@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Pembayaran</h4>
            <p class="text-muted mb-0">
                Catat pembayaran berdasarkan transaksi laundry.
            </p>
        </div>

        <a href="{{ route('pembayaran.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('pembayaran.store') }}" method="POST" id="formPembayaran">
        @csrf

        {{-- PILIH TRANSAKSI --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">1. Pilih Transaksi Laundry</h6>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kode Transaksi
                    </label>

                    <select name="transaksi_id"
                            id="transaksi_id"
                            class="form-select @error('transaksi_id') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Transaksi --</option>

                        @foreach($transaksis as $transaksi)
                            @php
                                $sudahDibayar = $transaksi->pembayarans->sum('jumlah_bayar');
                                $sisa = max(0, $transaksi->total_harga - $sudahDibayar);
                            @endphp

                            @if($sisa > 0)
                                <option
                                    value="{{ $transaksi->id }}"
                                    data-pelanggan="{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}"
                                    data-layanan="{{ $transaksi->layanan->nama_layanan ?? '-' }}"
                                    data-berat="{{ $transaksi->berat }}"
                                    data-harga="{{ $transaksi->harga }}"
                                    data-total="{{ $transaksi->total_harga }}"
                                    data-dibayar="{{ $sudahDibayar }}"
                                    data-sisa="{{ $sisa }}"
                                    {{ old('transaksi_id') == $transaksi->id ? 'selected' : '' }}>

                                    {{ $transaksi->kode_transaksi }}
                                    - {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @error('transaksi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- INFORMASI TRANSAKSI --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">2. Informasi Transaksi</h6>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" id="nama_pelanggan"
                               class="form-control bg-light" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Layanan Laundry</label>
                        <input type="text" id="nama_layanan"
                               class="form-control bg-light" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Berat Laundry</label>
                        <input type="text" id="berat"
                               class="form-control bg-light" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga per Kg</label>
                        <input type="text" id="harga"
                               class="form-control bg-light" readonly>
                    </div>

                </div>
            </div>
        </div>

        {{-- RINGKASAN TAGIHAN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">3. Ringkasan Tagihan</h6>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">Total Tagihan</small>
                            <h5 class="fw-bold mt-2" id="total">
                                Rp0
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">Sudah Dibayar</small>
                            <h5 class="fw-bold text-success mt-2" id="dibayar">
                                Rp0
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">Sisa Tagihan</small>
                            <h5 class="fw-bold text-danger mt-2" id="sisa">
                                Rp0
                            </h5>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- PEMBAYARAN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">4. Pembayaran Pelanggan</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Uang Diterima dari Pelanggan (Rp)
                    </label>

                    <input type="number"
                           name="jumlah_bayar"
                           id="jumlah_bayar"
                           class="form-control form-control-lg"
                           min="1"
                           step="0.01"
                           value="{{ old('jumlah_bayar') }}"
                           placeholder="Masukkan nominal uang"
                           required>

                    @error('jumlah_bayar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="text-muted">
                        Masukkan nominal uang yang diserahkan pelanggan,
                        bukan hanya sisa tagihan.
                    </small>
                </div>

                {{-- HASIL PERHITUNGAN KASIR --}}
                <div class="rounded border p-3 bg-light">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Tagihan</span>
                        <strong id="total_kasir">Rp0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Sisa Sebelum Pembayaran</span>
                        <strong id="sisa_sebelum">Rp0</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Uang Diterima</span>
                        <strong id="uang_diterima">Rp0</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold">UANG KEMBALIAN</span>
                        <h4 class="fw-bold text-success mb-0"
                            id="uang_kembalian">
                            Rp0
                        </h4>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Sisa Tagihan Setelah Pembayaran</span>
                        <h5 class="fw-bold text-danger mb-0"
                            id="sisa_setelah">
                            Rp0
                        </h5>
                    </div>

                    <div id="pesan_pembayaran" class="mt-3"></div>

                </div>
            </div>
        </div>

        {{-- DETAIL PEMBAYARAN --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">5. Detail Pembayaran</h6>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Pembayaran
                        </label>

                        <input type="date"
                               name="tanggal_pembayaran"
                               class="form-control"
                               value="{{ old('tanggal_pembayaran', date('Y-m-d')) }}"
                               required>

                        @error('tanggal_pembayaran')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Metode Pembayaran
                        </label>

                        <select name="metode_pembayaran"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Tunai"
                                {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>
                                Tunai
                            </option>
                            <option value="Transfer"
                                {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>
                                Transfer
                            </option>
                            <option value="QRIS"
                                {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>
                                QRIS
                            </option>
                        </select>

                        @error('metode_pembayaran')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('pembayaran.index') }}"
               class="btn btn-secondary">
                Batal
            </a>

            <button type="submit"
                    id="btnSimpan"
                    class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Pembayaran
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('transaksi_id');
    const inputBayar = document.getElementById('jumlah_bayar');
    const btnSimpan = document.getElementById('btnSimpan');

    let total = 0;
    let sudahDibayar = 0;
    let sisa = 0;

    const formatRupiah = angka => {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    };

    function tampilkanInformasi() {

        const option = select.options[select.selectedIndex];

        if (!select.value) {
            total = 0;
            sudahDibayar = 0;
            sisa = 0;
        } else {
            total = Number(option.dataset.total || 0);
            sudahDibayar = Number(option.dataset.dibayar || 0);
            sisa = Number(option.dataset.sisa || 0);
        }

        document.getElementById('nama_pelanggan').value =
            option.dataset.pelanggan || '';

        document.getElementById('nama_layanan').value =
            option.dataset.layanan || '';

        document.getElementById('berat').value =
            option.dataset.berat ? option.dataset.berat + ' Kg' : '';

        document.getElementById('harga').value =
            option.dataset.harga
                ? formatRupiah(option.dataset.harga)
                : '';

        document.getElementById('total').textContent =
            formatRupiah(total);

        document.getElementById('dibayar').textContent =
            formatRupiah(sudahDibayar);

        document.getElementById('sisa').textContent =
            formatRupiah(sisa);

        hitungPembayaran();
    }

    function hitungPembayaran() {

        const uangDiterima = Number(inputBayar.value || 0);

        // Nominal yang benar-benar masuk ke tagihan
        const pembayaranMasuk = Math.min(uangDiterima, sisa);

        // Kembalian hanya jika uang diterima melebihi sisa tagihan
        const kembalian = Math.max(0, uangDiterima - sisa);

        // Sisa tagihan setelah pembayaran
        const sisaSetelah = Math.max(0, sisa - uangDiterima);

        document.getElementById('total_kasir').textContent =
            formatRupiah(total);

        document.getElementById('sisa_sebelum').textContent =
            formatRupiah(sisa);

        document.getElementById('uang_diterima').textContent =
            formatRupiah(uangDiterima);

        document.getElementById('uang_kembalian').textContent =
            formatRupiah(kembalian);

        document.getElementById('sisa_setelah').textContent =
            formatRupiah(sisaSetelah);

        const pesan = document.getElementById('pesan_pembayaran');

        if (!select.value) {
            pesan.innerHTML =
                '<div class="alert alert-secondary mb-0">Silakan pilih transaksi terlebih dahulu.</div>';
        } else if (uangDiterima <= 0) {
            pesan.innerHTML =
                '<div class="alert alert-secondary mb-0">Masukkan uang yang diterima dari pelanggan.</div>';
        } else if (uangDiterima < sisa) {
            pesan.innerHTML =
                '<div class="alert alert-warning mb-0">Pembayaran sebagian. Masih ada sisa tagihan.</div>';
        } else {
            pesan.innerHTML =
                '<div class="alert alert-success mb-0">Pembayaran lunas. Kembalian: ' +
                formatRupiah(kembalian) + '</div>';
        }

        // Pembayaran tetap bisa disimpan meskipun uang diterima melebihi tagihan
        btnSimpan.disabled = !select.value || uangDiterima <= 0;

    }

    select.addEventListener('change', tampilkanInformasi);

    inputBayar.addEventListener('input', hitungPembayaran);

    tampilkanInformasi();

});
</script>
@endsection
