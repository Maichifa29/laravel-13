
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Layanan</h3>
            <p class="text-muted">Kelola jenis layanan LaundryKu</p>
        </div>

        <a href="{{ route('layanan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form action="{{ route('layanan.index') }}" method="GET"
                  class="row g-2 mb-3">

                <div class="col-md-5">
                    <input type="text" name="keyword"
                           class="form-control"
                           placeholder="Cari kode atau nama layanan..."
                           value="{{ request('keyword') }}">
                </div>

                <div class="col-auto">
                    <button class="btn btn-dark" type="submit">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('layanan.index') }}"
                       class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th>Kode Layanan</th>
                            <th>Nama Layanan</th>
                            <th>Harga per Kg</th>
                            <th>Estimasi</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($layanans as $index => $layanan)
                        <tr>
                            <td class="text-center">
                                {{ $layanans->firstItem() + $index }}
                            </td>

                            <td>{{ $layanan->kode_layanan }}</td>

                            <td>{{ $layanan->nama_layanan }}</td>

                            <td>
                                Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                {{ $layanan->estimasi }} hari
                            </td>

                            <td class="text-center">
                                <a href="{{ route('layanan.edit', $layanan->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('layanan.destroy', $layanan->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data layanan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Total layanan: {{ $layanans->total() }}
                </small>

                {{ $layanans->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>
@endsection
