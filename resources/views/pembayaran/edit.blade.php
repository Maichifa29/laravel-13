
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Edit Pembayaran</h3>
        <p class="text-muted">Perbarui informasi transaksi pembayaran.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('pembayaran.update', $pembayaran->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Pembayaran</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $pembayaran->kode_pembayaran }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Pelanggan</label>

                        <select name="pelanggan_id" class="form-select" required>
                            @foreach($pelanggans as $pelanggan)
                                <option value="{{ $pelanggan->id }}"
                                    {{ old('pelanggan_id', $pembayaran->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>
                                    {{ $pelanggan->kode_pelanggan }}
                                    - {{ $pelanggan->nama_pelanggan }}
                                </option>
                            @endforeach
                        </select>

                        @error('pelanggan_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Layanan</label>

                        <select name="layanan_id" id="layanan_id"
                                class="form-select" required>

                            @foreach($layanans as $layanan)
                                <option value="{{ $layanan->id }}"
                                        data-harga="{{ $layanan->harga }}"
                                    {{ old('layanan_id', $pembayaran->layanan_id) == $layanan->id ? 'selected' : '' }}>
                                    {{ $layanan->nama_layanan }}
                                    - Rp {{ number_format($layanan->harga, 0, ',', '.') }}/Kg
                                </option>
                            @endforeach

                        </select>

                        @error('layanan_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Berat Cucian (Kg)</label>

                        <input type="number"
                               name="berat"
                               id="berat"
                               class="form-control"
                               step="0.01"
                               min="0.01"
                               value="{{ old('berat', $pembayaran->berat) }}"
                               required>

                        @error('berat')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Per Kg</label>
                        <input type="text" id="harga"
                               class="form-control" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Pembayaran</label>
                        <input type="text" id="total"
                               class="form-control fw-bold text-primary"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Pembayaran</label>

                        <input type="date"
                               name="tanggal_pembayaran"
                               class="form-control"
                               value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Metode Pembayaran</label>

                        <select name="metode_pembayaran" class="form-select" required>
                            @foreach(['Tunai', 'Transfer', 'QRIS'] as $metode)
                                <option value="{{ $metode }}"
                                    {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == $metode ? 'selected' : '' }}>
                                    {{ $metode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Pembayaran</label>

                        <select name="status_pembayaran" class="form-select" required>
                            @foreach(['Belum Lunas', 'Lunas'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status_pembayaran', $pembayaran->status_pembayaran) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pembayaran.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Pembayaran
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    const layanan = document.getElementById('layanan_id');
    const berat = document.getElementById('berat');
    const harga = document.getElementById('harga');
    const total = document.getElementById('total');

    function hitungTotal() {
        const option = layanan.options[layanan.selectedIndex];
        const hargaLayanan = Number(option.dataset.harga || 0);
        const beratCucian = Number(berat.value || 0);

        const hasil = hargaLayanan * beratCucian;

        harga.value = hargaLayanan
            ? 'Rp ' + hargaLayanan.toLocaleString('id-ID')
            : '';

        total.value = hasil
            ? 'Rp ' + hasil.toLocaleString('id-ID')
            : '';
    }

    layanan.addEventListener('change', hitungTotal);
    berat.addEventListener('input', hitungTotal);

    hitungTotal();
</script>

@endsection
