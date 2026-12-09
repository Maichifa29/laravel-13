
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Pembayaran</h3>
            <p class="text-muted">Manajemen transaksi pembayaran LaundryKu</p>
        </div>

        <a href="{{ route('pembayaran.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pembayaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ route('pembayaran.index') }}"
                  class="mb-3">
                <div class="input-group">
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Cari kode, pelanggan, atau layanan..."
                           value="{{ request('keyword') }}">

                    <button class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('pembayaran.index') }}"
                       class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Pembayaran</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total Bayar</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="140">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pembayarans as $item)

                        <tr>
                            <td>{{ $loop->iteration + ($pembayarans->currentPage()-1)*$pembayarans->perPage() }}</td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $item->kode_pembayaran }}
                                </span>
                            </td>

                            <td>
                                {{ $item->pelanggan->nama_pelanggan }}
                            </td>

                            <td>
                                {{ $item->layanan->nama_layanan }}
                            </td>

                            <td>{{ number_format($item->berat, 2, ',', '.') }} Kg</td>

                            <td class="fw-bold text-primary">
                                Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->metode_pembayaran }}</td>

                            <td>
                                @if($item->status_pembayaran == 'Lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Lunas</span>
                                @endif
                            </td>

                            <td>{{ $item->tanggal_pembayaran->format('d-m-Y') }}</td>

                            <td>
                                <a href="{{ route('pembayaran.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('pembayaran.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Belum ada data pembayaran.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{ $pembayarans->links() }}

        </div>
    </div>

</div>

@endsection
