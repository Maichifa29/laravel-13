
@extends('layouts.app')

@section('content')

<style>
    @media print {
        .no-print {
            display: none !important;
        }

        .container-fluid {
            width: 100% !important;
            padding: 0 !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        body {
            font-size: 12px;
        }

        table {
            width: 100% !important;
        }

        .table {
            font-size: 11px;
        }

        h3 {
            text-align: center;
        }
    }
</style>

<div class="container-fluid">

    {{-- Judul --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Laporan Transaksi</h3>
            <p class="text-muted mb-0">
                Laporan seluruh transaksi laundry.
            </p>
        </div>

        <a href="{{ route('laporan.transaksi.cetak', request()->query()) }}"
   target="_blank"
   class="btn btn-primary no-print">

    <i class="bi bi-printer"></i>
    Cetak Laporan

</a>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Jumlah Transaksi
                    </div>

                    <h3 class="fw-bold text-primary">
                        {{ number_format($jumlahTransaksi, 0, ',', '.') }}
                    </h3>

                    <small class="text-muted">
                        Total transaksi sesuai filter
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Nilai Transaksi
                    </div>

                    <h3 class="fw-bold text-success">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>

                    <small class="text-muted">
                        Akumulasi total harga transaksi
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Filter Laporan --}}
    <div class="card border-0 shadow-sm mb-4 no-print">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-funnel"></i> Filter Laporan
            </h5>

            <form action="{{ route('laporan.transaksi') }}"
                  method="GET">

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Awal</label>

                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Akhir</label>

                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status Transaksi</label>

                        <select name="status_transaksi"
                                class="form-select">

                            <option value="">Semua Status</option>

                            @foreach(['Baru', 'Diproses', 'Selesai', 'Diambil', 'Dibatalkan'] as $status)
                                <option value="{{ $status }}"
                                    {{ request('status_transaksi') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3 mb-3 d-flex align-items-end gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Tampilkan
                        </button>

                        <a href="{{ route('laporan.transaksi') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </div>

                @foreach($errors->all() as $error)
                    <div class="text-danger small">
                        {{ $error }}
                    </div>
                @endforeach

            </form>
        </div>
    </div>

    {{-- Informasi Cetak --}}
    <div class="d-none d-print-block text-center mb-3">
        <h3 class="fw-bold">LAUNDRYKU</h3>
        <h5>LAPORAN TRANSAKSI LAUNDRY</h5>

        <p>
            Periode:
            {{ request('tanggal_awal') ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y') : 'Semua tanggal' }}
            s/d
            {{ request('tanggal_akhir') ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y') : 'Semua tanggal' }}
        </p>
    </div>

    {{-- Tabel Laporan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transaksis as $transaksi)

                            <tr>
                                <td>
                                    {{ $transaksis->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $transaksi->kode_transaksi }}
                                </td>

                                <td>
                                    {{ $transaksi->created_at?->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaksi->layanan->nama_layanan ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format((float) $transaksi->berat, 2, ',', '.') }}
                                    Kg
                                </td>

                                <td class="fw-semibold">
                                    Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @php
                                        $warna = match($transaksi->status_transaksi) {
                                            'Baru' => 'primary',
                                            'Diproses' => 'warning',
                                            'Selesai' => 'success',
                                            'Diambil' => 'secondary',
                                            'Dibatalkan' => 'danger',
                                            default => 'dark'
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $warna }}">
                                        {{ $transaksi->status_transaksi }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-inbox fs-3 text-muted"></i>

                                    <p class="text-muted mb-0">
                                        Belum ada data transaksi.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3 no-print">
                {{ $transaksis->links() }}
            </div>

            {{-- Tanda Tangan --}}
            <div class="d-none d-print-block mt-5">
                <div class="row justify-content-end">
                    <div class="col-4 text-center">
                        <p>
                            Dicetak tanggal
                            {{ now()->format('d-m-Y') }}
                        </p>

                        <br><br><br>

                        <p class="fw-bold">
                            ( ................................ )
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
