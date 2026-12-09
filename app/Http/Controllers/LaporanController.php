<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Menampilkan laporan transaksi
    public function transaksi(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
            'status_transaksi' => 'nullable|string',
        ]);

        $query = Transaksi::with([
            'pelanggan',
            'layanan'
        ]);

        // Filter tanggal awal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_awal
            );
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Filter status transaksi
        if ($request->filled('status_transaksi')) {
            $query->where(
                'status_transaksi',
                $request->status_transaksi
            );
        }

        // Menghitung jumlah dan nilai transaksi
        $jumlahTransaksi = (clone $query)->count();

        $totalPendapatan = (clone $query)->sum('total_harga');

        // Mengambil data transaksi
        $transaksis = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('laporan.transaksi', compact(
            'transaksis',
            'jumlahTransaksi',
            'totalPendapatan'
        ));
    }
    // Cetak seluruh laporan transaksi
public function cetakTransaksi(Request $request)
{
    $request->validate([
        'tanggal_awal' => 'nullable|date',
        'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        'status_transaksi' => 'nullable|string',
    ]);

    $query = Transaksi::with([
        'pelanggan',
        'layanan'
    ]);

    // Filter tanggal awal
    if ($request->filled('tanggal_awal')) {
        $query->whereDate('created_at', '>=', $request->tanggal_awal);
    }

    // Filter tanggal akhir
    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('created_at', '<=', $request->tanggal_akhir);
    }

    // Filter status
    if ($request->filled('status_transaksi')) {
        $query->where('status_transaksi', $request->status_transaksi);
    }

    // Mengambil seluruh data tanpa pagination
    $transaksis = $query->latest()->get();

    $jumlahTransaksi = $transaksis->count();

    $totalPendapatan = $transaksis->sum('total_harga');

    return view('laporan.cetak-transaksi', compact(
        'transaksis',
        'jumlahTransaksi',
        'totalPendapatan'
    ));
}
}

