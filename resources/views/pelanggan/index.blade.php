
@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page-heading', 'Data Pelanggan')

@section('content')

<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h5 class="fw-bold mb-1">Data Pelanggan Laundry</h5>
            <small class="text-secondary">
                Kelola informasi pelanggan.
            </small>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            {{-- Tombol Cetak PDF --}}
            <a href="{{ route('pelanggan.pdf', request()->only('keyword')) }}"
               class="btn btn-danger"
               target="_blank">
                <i class="bi bi-file-earmark-pdf"></i>
                Cetak PDF
            </a>

            {{-- Tombol Tambah --}}
            <a href="{{ route('pelanggan.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                Tambah Pelanggan
            </a>

        </div>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Form pencarian --}}
    <form method="GET"
          action="{{ route('pelanggan.index') }}"
          class="mb-3">

        <div class="input-group" style="max-width:400px;">

            <input type="text"
                   name="keyword"
                   class="form-control"
                   placeholder="Cari nama, kode atau telepon..."
                   value="{{ request('keyword') }}">

            <button type="submit"
                    class="btn btn-outline-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

            @if(request('keyword'))
                <a href="{{ route('pelanggan.index') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            @endif

        </div>
    </form>

    {{-- Tabel pelanggan --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>Jenis Kelamin</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pelanggans as $pelanggan)

                    <tr>

                        <td>
                            {{ $pelanggans->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark">
                                {{ $pelanggan->kode_pelanggan }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            {{ $pelanggan->nama_pelanggan }}
                        </td>

                        <td>
                            {{ $pelanggan->jenis_kelamin }}
                        </td>

                        <td>
                            {{ $pelanggan->no_telepon }}
                        </td>

                        <td>
                            {{ $pelanggan->alamat ?? '-' }}
                        </td>

                        <td>
                            <div class="d-flex gap-1">

                                {{-- Edit --}}
                                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="text-center text-secondary py-4">

                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                            Belum ada data pelanggan.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Informasi jumlah data --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

        <small class="text-secondary">

            Menampilkan
            {{ $pelanggans->firstItem() ?? 0 }}
            sampai
            {{ $pelanggans->lastItem() ?? 0 }}

            dari
            {{ $pelanggans->total() }}
            data pelanggan.

        </small>

        {{-- Pagination --}}
        <div>
            {{ $pelanggans->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>

@endsection
