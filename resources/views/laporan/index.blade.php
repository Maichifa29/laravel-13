
@extends('layouts.app')

@section('title', 'Laporan')
@section('page-heading', 'Laporan')

@section('content')

<div class="container-fluid px-0">

    <div class="mb-4">
        <h4 class="fw-bold">Pusat Laporan LaundryKu</h4>
        <p class="text-secondary">
            Pilih jenis laporan yang ingin dilihat.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mb-3"
                         style="width:55px;height:55px;">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>

                    <h5 class="fw-bold">Laporan Transaksi</h5>

                    <p class="text-secondary">
                        Melihat data transaksi laundry berdasarkan
                        periode tertentu.
                    </p>

                    <a href="{{ route('laporan.transaksi') }}"
                       class="btn btn-primary">
                        Lihat Laporan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
