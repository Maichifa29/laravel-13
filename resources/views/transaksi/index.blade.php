@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Transaksi Laundry</h3>
            <p class="text-muted mb-0">Kelola pesanan dan proses laundry pelanggan.</p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            + Tambah Transaksi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('transaksi.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari kode transaksi atau nama pelanggan..."
                        value="{{ request('keyword') }}"
                    >
                    <button class="btn btn-outline-primary">Cari</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total Harga</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksis as $transaksi)
                        <tr>
                            <td>{{ $transaksis->firstItem() + $loop->index }}</td>
                            <td>{{ $transaksi->kode_transaksi }}</td>
                            <td>{{ $transaksi->pelanggan->nama_pelanggan }}</td>
                            <td>{{ $transaksi->layanan->nama_layanan }}</td>
                            <td>{{ $transaksi->berat }} kg</td>
                            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $transaksi->tanggal_masuk->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $transaksi->status_transaksi }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('transaksi.show', $transaksi->id) }}"
                                   class="btn btn-sm btn-info text-white">Detail</a>

                                <a href="{{ route('transaksi.edit', $transaksi->id) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('transaksi.destroy', $transaksi->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                Belum ada data transaksi laundry.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $transaksis->links() }}

        </div>
    </div>
</div>
@endsection