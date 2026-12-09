
@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page-heading', 'Pengaturan Aplikasi')

@section('content')

<div class="container-fluid px-0">

    <!-- HEADER -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan Usaha</h4>
        <p class="text-secondary mb-0">
            Kelola identitas, informasi kontak, logo, dan nota usaha laundry.
        </p>
    </div>

    <!-- PESAN SUKSES -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- PESAN VALIDASI -->
    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong><i class="bi bi-exclamation-circle me-2"></i>
                Data belum dapat disimpan.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengaturan.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <!-- INFORMASI USAHA -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 p-4">
                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                                 style="width:45px;height:45px;">
                                <i class="bi bi-building fs-4"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">
                                    Informasi Usaha
                                </h5>

                                <small class="text-secondary">
                                    Identitas dan informasi kontak usaha.
                                </small>
                            </div>

                        </div>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Nama Usaha
                            </label>

                            <input type="text"
                                   name="nama_usaha"
                                   class="form-control"
                                   value="{{ old('nama_usaha', $pengaturan->nama_usaha) }}"
                                   placeholder="Contoh: LaundryKu"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Deskripsi Usaha
                            </label>

                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tuliskan deskripsi usaha laundry">{{ old('deskripsi', $pengaturan->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Alamat Usaha
                            </label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap usaha">{{ old('alamat', $pengaturan->alamat) }}</textarea>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-telephone me-1"></i>
                                    Nomor Telepon
                                </label>

                                <input type="text"
                                       name="no_telepon"
                                       class="form-control"
                                       value="{{ old('no_telepon', $pengaturan->no_telepon) }}"
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-envelope me-1"></i>
                                    Email Usaha
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $pengaturan->email) }}"
                                       placeholder="email@contoh.com">
                            </div>

                        </div>

                        <hr class="my-3">

                        <div class="mb-2">
                            <h6 class="fw-bold mb-1">
                                <i class="bi bi-receipt text-primary me-2"></i>
                                Informasi Nota
                            </h6>

                            <small class="text-secondary">
                                Pesan yang ditampilkan pada bagian bawah nota.
                            </small>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-semibold">
                                Footer Nota
                            </label>

                            <textarea name="footer_nota"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Terima kasih telah menggunakan layanan kami.">{{ old('footer_nota', $pengaturan->footer_nota) }}</textarea>
                        </div>

                    </div>
                </div>

            </div>

            <!-- LOGO USAHA -->
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 p-4">

                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center"
                                 style="width:45px;height:45px;">
                                <i class="bi bi-image fs-4"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">
                                    Logo Usaha
                                </h5>

                                <small class="text-secondary">
                                    Identitas visual LaundryKu.
                                </small>
                            </div>

                        </div>

                    </div>

                    <div class="card-body p-4">

                        <div class="bg-light rounded-4 p-4 text-center mb-4">

                            <div class="d-flex justify-content-center align-items-center"
                                 style="min-height:160px;">

                                @if($pengaturan->logo)
                                    <img id="previewLogo"
                                         src="{{ asset('storage/' . $pengaturan->logo) }}"
                                         alt="Logo Usaha"
                                         style="width:150px;height:150px;object-fit:contain;">
                                @else
                                    <div id="logoKosong"
                                         class="d-flex justify-content-center align-items-center rounded-circle bg-white"
                                         style="width:140px;height:140px;">
                                        <i class="bi bi-droplet-fill text-primary"
                                           style="font-size:65px;"></i>
                                    </div>

                                    <img id="previewLogo"
                                         src=""
                                         alt="Preview Logo"
                                         style="width:150px;height:150px;object-fit:contain;display:none;">
                                @endif

                            </div>

                            <h6 class="fw-bold mt-3 mb-1">
                                {{ $pengaturan->nama_usaha }}
                            </h6>

                            <small class="text-secondary">
                                Sistem Informasi Manajemen Laundry
                            </small>

                        </div>

                        <label class="form-label fw-semibold">
                            Unggah Logo Baru
                        </label>

                        <input type="file"
                               name="logo"
                               id="logo"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="text-secondary d-block mt-2">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.
                        </small>

                        <div class="alert alert-info mt-4 mb-0 small">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Logo akan digunakan pada bagian sidebar aplikasi.
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- TOMBOL -->
        <div class="d-flex justify-content-end gap-2 mt-4">

            <a href="{{ route('dashboard') }}"
               class="btn btn-light border px-4 py-2">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <button type="submit"
                    class="btn btn-primary px-4 py-2">
                <i class="bi bi-save me-2"></i>
                Simpan Pengaturan
            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputLogo = document.getElementById('logo');
    const previewLogo = document.getElementById('previewLogo');
    const logoKosong = document.getElementById('logoKosong');

    if (inputLogo) {
        inputLogo.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewLogo.src = event.target.result;
                previewLogo.style.display = 'block';

                if (logoKosong) {
                    logoKosong.style.display = 'none';
                }
            };

            reader.readAsDataURL(file);
        });
    }

});
</script>
@endpush
