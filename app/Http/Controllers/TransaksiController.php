<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    // Menampilkan seluruh transaksi
    public function index(Request $request)
    {
        $query = Transaksi::with([
            'pelanggan',
            'layanan'
        ]);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_transaksi', 'like', "%{$keyword}%")
                    ->orWhereHas('pelanggan', function ($p) use ($keyword) {
                        $p->where('nama_pelanggan', 'like', "%{$keyword}%");
                    });
            });
        }

        $transaksis = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }


    // Form tambah transaksi
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();

        $layanans = Layanan::orderBy('nama_layanan')->get();

        return view('transaksi.create', compact(
            'pelanggans',
            'layanans'
        ));
    }


    // Simpan transaksi baru
    public function store(Request $request)
    {
        $validated = $request->validate([
    'pelanggan_id' => 'required|exists:pelanggans,id',
    'layanan_id' => 'required|exists:layanans,id',
    'berat' => 'required|numeric|min:0.01',
    'tanggal_masuk' => 'required|date',
    'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',

    'status_transaksi' => 'required|in:Menunggu,Diproses,Dicuci,Disetrika,Siap Diambil,Selesai,Dibatalkan',

    'catatan' => 'nullable|string',
]);

        // Ambil harga dari tabel layanan
        $layanan = Layanan::findOrFail($validated['layanan_id']);

        $harga = (float) $layanan->harga;

        $berat = (float) $validated['berat'];

        $total = $berat * $harga;

        // Simpan transaksi
        Transaksi::create([
            'kode_transaksi' => 'TRX-' .
                now()->format('YmdHis') . '-' .
                Str::upper(Str::random(4)),

            'pelanggan_id' => $validated['pelanggan_id'],
            'layanan_id' => $validated['layanan_id'],

            'berat' => $berat,
            'harga' => $harga,
            'total_harga' => $total,

            'tanggal_masuk' => $validated['tanggal_masuk'],
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,

            'status_transaksi' => $validated['status_transaksi'],

            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi laundry berhasil ditambahkan.');
    }


    // Menampilkan detail transaksi
    public function show(Transaksi $transaksi)
    {
        $transaksi->load([
            'pelanggan',
            'layanan',
            'pembayarans'
        ]);

        return view('transaksi.show', compact('transaksi'));
    }


    // Form edit transaksi
    
public function edit(Transaksi $transaksi)
{
    // Mengambil data relasi transaksi
    $transaksi->load([
        'pelanggan',
        'layanan',
        'pembayarans'
    ]);

    // Mengambil data pelanggan
    $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();

    // Mengambil data layanan
    $layanans = Layanan::orderBy('nama_layanan')->get();

    // Cek apakah transaksi sudah memiliki pembayaran
    $sudahAdaPembayaran = Pembayaran::where(
        'transaksi_id',
        $transaksi->id
    )->exists();

    return view('transaksi.edit', compact(
        'transaksi',
        'pelanggans',
        'layanans',
        'sudahAdaPembayaran'
    ));
}



    // Memperbarui transaksi
    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'layanan_id' => 'required|exists:layanans,id',
            'berat' => 'required|numeric|min:0.01',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status_transaksi' => 'required|in:Menunggu,Diproses,Dicuci,Disetrika,Siap Diambil,Selesai,Dibatalkan',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $transaksi) {

            // Mengunci data transaksi selama proses update
            $transaksi = Transaksi::whereKey($transaksi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cek total pembayaran yang sudah masuk
            $totalDibayar = (float) Pembayaran::where(
                'transaksi_id',
                $transaksi->id
            )->sum('jumlah_bayar');

            // Ambil data layanan terbaru
            $layanan = Layanan::findOrFail(
                $validated['layanan_id']
            );

            $harga = (float) $layanan->harga;

            $berat = (float) $validated['berat'];

            $totalBaru = $berat * $harga;

            // Jika sudah ada pembayaran, data tagihan tidak boleh berubah
            if ($totalDibayar > 0) {

                $dataKeuanganBerubah =
                    (int) $validated['pelanggan_id'] !== (int) $transaksi->pelanggan_id ||
                    (int) $validated['layanan_id'] !== (int) $transaksi->layanan_id ||
                    abs($berat - (float) $transaksi->berat) > 0.0001 ||
                    abs($harga - (float) $transaksi->harga) > 0.01;

                if ($dataKeuanganBerubah) {
                    throw ValidationException::withMessages([
                        'berat' => 'Transaksi sudah memiliki pembayaran. Data pelanggan, layanan, dan berat tidak dapat diubah karena akan memengaruhi tagihan.'
                    ]);
                }

                // Status dibatalkan tidak diperbolehkan jika sudah dibayar
                if ($validated['status_transaksi'] === 'Dibatalkan') {
                    throw ValidationException::withMessages([
                        'status_transaksi' => 'Transaksi yang sudah memiliki pembayaran tidak dapat dibatalkan. Periksa pembayaran terlebih dahulu.'
                    ]);
                }
            }

            // Update data transaksi
            $transaksi->update([
                'pelanggan_id' => $validated['pelanggan_id'],
                'layanan_id' => $validated['layanan_id'],

                'berat' => $berat,
                'harga' => $harga,
                'total_harga' => $totalBaru,

                'tanggal_masuk' => $validated['tanggal_masuk'],
                'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,

                'status_transaksi' => $validated['status_transaksi'],

                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi laundry berhasil diperbarui.');
    }


    // Menghapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {

            $transaksi = Transaksi::whereKey($transaksi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cek apakah transaksi memiliki riwayat pembayaran
            $adaPembayaran = Pembayaran::where(
                'transaksi_id',
                $transaksi->id
            )->exists();

            if ($adaPembayaran) {
                throw ValidationException::withMessages([
                    'transaksi' => 'Transaksi tidak dapat dihapus karena sudah memiliki riwayat pembayaran.'
                ]);
            }

            $transaksi->delete();
        });

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi laundry berhasil dihapus.');
    }
}
