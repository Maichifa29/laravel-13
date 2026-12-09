<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    // Menampilkan seluruh pembayaran
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pembayarans = Pembayaran::with([
            'transaksi.pelanggan',
            'transaksi.layanan',
            'pelanggan',
            'layanan'
        ])
        ->when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_pembayaran', 'like', "%{$keyword}%")
                    ->orWhereHas('transaksi', function ($t) use ($keyword) {
                        $t->where('kode_transaksi', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('transaksi.pelanggan', function ($p) use ($keyword) {
                        $p->where('nama_pelanggan', 'like', "%{$keyword}%");
                    });
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('pembayaran.index', compact('pembayarans'));
    }


    // Form tambah pembayaran
    public function create()
    {
        $transaksis = Transaksi::with([
            'pelanggan',
            'layanan',
            'pembayarans'
        ])
        ->where('status_transaksi', '!=', 'Dibatalkan')
        ->latest()
        ->get();

        return view('pembayaran.create', compact('transaksis'));
    }


    // Simpan pembayaran dan hitung kembalian
    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'jumlah_bayar' => 'required|numeric|min:1',
            'tanggal_pembayaran' => 'required|date',
            'metode_pembayaran' => 'required|in:Tunai,Transfer,QRIS',
        ]);

        DB::transaction(function () use ($validated) {

            $transaksi = Transaksi::whereKey($validated['transaksi_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status_transaksi === 'Dibatalkan') {
                throw ValidationException::withMessages([
                    'transaksi_id' => 'Transaksi yang dibatalkan tidak dapat dibayar.'
                ]);
            }

            // Menghitung total tagihan
            $totalTagihan = (float) $transaksi->total_harga;

            // Menghitung pembayaran sebelumnya
            $sudahDibayar = (float) Pembayaran::where(
                'transaksi_id',
                $transaksi->id
            )->sum('jumlah_bayar');

            // Uang yang diberikan pelanggan
            $uangDiterima = (float) $validated['jumlah_bayar'];

            // Menghitung sisa tagihan
            $sisaTagihan = max(0, $totalTagihan - $sudahDibayar);

            // Pastikan transaksi belum lunas
            if ($sisaTagihan <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' => 'Transaksi ini sudah lunas.'
                ]);
            }

            // Nominal yang benar-benar masuk ke tagihan
            $jumlahMasuk = min($uangDiterima, $sisaTagihan);

            // Menghitung uang kembalian
            $uangKembalian = max(0, $uangDiterima - $sisaTagihan);

            // Menentukan status pembayaran
            $totalSetelahBayar = $sudahDibayar + $jumlahMasuk;

            $status = $totalSetelahBayar >= $totalTagihan
                ? 'Lunas'
                : 'Belum Lunas';

            Pembayaran::create([
                'kode_pembayaran' => 'BYR-' .
                    now()->format('YmdHis') . '-' .
                    Str::upper(Str::random(4)),

                'transaksi_id' => $transaksi->id,

                // Data pelanggan dan layanan
                'pelanggan_id' => $transaksi->pelanggan_id,
                'layanan_id' => $transaksi->layanan_id,
                'berat' => $transaksi->berat,
                'harga' => $transaksi->harga,

                // Total tagihan transaksi
                'total_bayar' => $totalTagihan,

                // Nominal yang masuk ke tagihan
                'jumlah_bayar' => $jumlahMasuk,

                // Tanggal dan metode pembayaran
                'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
                'metode_pembayaran' => $validated['metode_pembayaran'],

                'status_pembayaran' => $status,
            ]);

            // Memperbarui status seluruh pembayaran transaksi
            $this->perbaruiStatusPembayaran(
                $transaksi->id,
                $totalTagihan
            );
        });

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditambahkan!');
    }


    // Form edit pembayaran
    // Form edit pembayaran
public function edit(Pembayaran $pembayaran)
{
    $pembayaran->load([
        'transaksi.pelanggan',
        'transaksi.layanan',
        'pelanggan',
        'layanan'
    ]);

    $pelanggans = \App\Models\Pelanggan::orderBy(
        'nama_pelanggan',
        'asc'
    )->get();

    $layanans = \App\Models\Layanan::orderBy(
        'nama_layanan',
        'asc'
    )->get();

    return view('pembayaran.edit', compact(
        'pembayaran',
        'pelanggans',
        'layanans'
    ));
}


    // Update pembayaran
   
// Update pembayaran
public function update(Request $request, Pembayaran $pembayaran)
{
    $validated = $request->validate([
        'pelanggan_id' => 'required|exists:pelanggans,id',
        'layanan_id' => 'required|exists:layanans,id',
        'berat' => 'required|numeric|min:0.01',
        'tanggal_pembayaran' => 'required|date',
        'metode_pembayaran' => 'required|in:Tunai,Transfer,QRIS',
        'status_pembayaran' => 'required|in:Belum Lunas,Lunas',
    ]);

    DB::transaction(function () use ($validated, $pembayaran) {

        // Ambil data layanan
        $layanan = Layanan::findOrFail($validated['layanan_id']);

        // Hitung total pembayaran
        $berat = (float) $validated['berat'];
        $harga = (float) $layanan->harga;
        $totalBayar = $berat * $harga;

        // Simpan perubahan pembayaran
        $pembayaran->update([
            'pelanggan_id' => $validated['pelanggan_id'],
            'layanan_id' => $validated['layanan_id'],
            'berat' => $berat,
            'harga' => $harga,
            'total_bayar' => $totalBayar,
            'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => $validated['status_pembayaran'],
        ]);

        // Jika terhubung dengan transaksi,
        // hitung ulang status berdasarkan total pembayaran.
        if ($pembayaran->transaksi_id) {

            $transaksi = Transaksi::find($pembayaran->transaksi_id);

            if ($transaksi) {
                $this->perbaruiStatusPembayaran(
                    $transaksi->id,
                    (float) $transaksi->total_harga
                );
            }
        }
    });

    return redirect()
        ->route('pembayaran.index')
        ->with('success', 'Pembayaran berhasil diperbarui!');
}



    // Hapus pembayaran
    public function destroy(Pembayaran $pembayaran)
    {
        DB::transaction(function () use ($pembayaran) {

            $transaksiId = $pembayaran->transaksi_id;

            $pembayaran->delete();

            if ($transaksiId) {
                $transaksi = Transaksi::find($transaksiId);

                if ($transaksi) {
                    $this->perbaruiStatusPembayaran(
                        $transaksiId,
                        (float) $transaksi->total_harga
                    );
                }
            }
        });

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus!');
    }


    // Menghitung ulang status pembayaran
    private function perbaruiStatusPembayaran($transaksiId, $totalTagihan)
    {
        $totalDibayar = (float) Pembayaran::where(
            'transaksi_id',
            $transaksiId
        )->sum('jumlah_bayar');

        $status = $totalDibayar >= $totalTagihan
            ? 'Lunas'
            : 'Belum Lunas';

        Pembayaran::where('transaksi_id', $transaksiId)
            ->update([
                'status_pembayaran' => $status,
                'total_bayar' => $totalTagihan,
            ]);
    }
}
