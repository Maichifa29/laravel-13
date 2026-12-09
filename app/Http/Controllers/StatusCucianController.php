<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class StatusCucianController extends Controller
{
    // Menampilkan halaman cek status
    public function index()
    {
        return view('pelanggan.cek-status');
    }

    // Memeriksa status cucian
    public function cek(Request $request)
    {
        $request->validate([
            'kode_transaksi' => 'required|string',
            'no_telepon' => 'required|string',
        ], [
            'kode_transaksi.required' => 'Kode transaksi wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
        ]);

        $transaksi = Transaksi::with(['pelanggan', 'layanan'])
            ->where('kode_transaksi', $request->kode_transaksi)
            ->whereHas('pelanggan', function ($query) use ($request) {
                $query->where('no_telepon', $request->no_telepon);
            })
            ->first();

        if (!$transaksi) {
            return back()
                ->withErrors([
                    'cek_status' => 'Data tidak ditemukan. Periksa kembali kode transaksi dan nomor telepon Anda.'
                ])
                ->withInput();
        }

        return view('pelanggan.cek-status', compact('transaksi'));
    }
}
