
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Transaksi Laundry</h3>
            <p class="text-muted mb-0">
                Informasi lengkap transaksi pelanggan
            </p>
        </div>

        <a href="{{ route('transaksi.index') }}"
           class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Informasi Transaksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0">
                Informasi Transaksi
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="text-muted small">Kode Transaksi</label>
                    <h6 class="fw-bold">
                        {{ $transaksi->kode_transaksi }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Status Transaksi</label>
                    <div>
                        @php
                            $warna = match($transaksi->status_transaksi) {
                                'Selesai' => 'success',
                                'Diproses' => 'primary',
                                'Dibatalkan' => 'danger',
                                default => 'warning'
                            };
                        @endphp

                        <span class="badge bg-{{ $warna }}">
                            {{ $transaksi->status_transaksi }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Masuk</label>
                    <h6>
                        {{ \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d-m-Y') }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Selesai</label>
                    <h6>
                        {{ \Carbon\Carbon::parse($transaksi->tanggal_selesai)->format('d-m-Y') }}
                    </h6>
                </div>

            </div>
        </div>
    </div>

    {{-- Informasi Pelanggan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                Informasi Pelanggan
            </h5>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="text-muted small">Kode Pelanggan</label>
                    <h6>
                        {{ $transaksi->pelanggan->kode_pelanggan ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nama Pelanggan</label>
                    <h6>
                        {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nomor Telepon</label>
                    <h6>
                        {{ $transaksi->pelanggan->no_telepon ?? '-' }}
                    </h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Alamat</label>
                    <h6>
                        {{ $transaksi->pelanggan->alamat ?? '-' }}
                    </h6>
                </div>

            </div>

        </div>
    </div>

    {{-- Informasi Layanan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                Detail Layanan Laundry
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Harga / Kg</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                {{ $transaksi->layanan->nama_layanan ?? '-' }}
                            </td>

                            <td>
                                {{ number_format((float) $transaksi->berat, 2, ',', '.') }}
                                Kg
                            </td>

                            <td>
                                Rp {{ number_format((float) $transaksi->harga, 0, ',', '.') }}
                            </td>

                            <td class="fw-bold text-primary">
                                Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                <label class="text-muted small">Catatan Transaksi</label>
                <p class="mb-0">
                    {{ $transaksi->catatan ?: 'Tidak ada catatan.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="{{ route('transaksi.edit', $transaksi->id) }}"
           class="btn btn-warning">
            <i class="bi bi-pencil-square"></i>
            Edit Transaksi
        </a>

        <a href="{{ route('transaksi.index') }}"
           class="btn btn-secondary">
            Tutup
        </a>

    </div>

</div>

@endsection
