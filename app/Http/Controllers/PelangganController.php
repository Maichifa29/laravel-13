<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PelangganController extends Controller
{
    // Menampilkan data pelanggan
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $pelanggans = Pelanggan::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_pelanggan', 'like', "%{$keyword}%")
                  ->orWhere('kode_pelanggan', 'like', "%{$keyword}%")
                  ->orWhere('no_telepon', 'like', "%{$keyword}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('pelanggan.index', compact('pelanggans'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('pelanggan.create');
    }

    // Menyimpan data pelanggan
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telepon' => 'required|string|max:13',
            'alamat' => 'nullable|string',
        ]);

        // Membuat kode pelanggan otomatis 9 karakter
        do {
            $kode = 'PLG' . str_pad(
                random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );
        } while (
            Pelanggan::where('kode_pelanggan', $kode)->exists()
        );

        Pelanggan::create([
            'kode_pelanggan' => $kode,
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    // Memperbarui data pelanggan
    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telepon' => 'required|string|max:13',
            'alamat' => 'nullable|string',
        ]);

        $pelanggan->update($request->only([
            'nama_pelanggan',
            'jenis_kelamin',
            'no_telepon',
            'alamat',
        ]));

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    // Menghapus data pelanggan
    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus!');
    }


// Mencetak laporan pelanggan ke PDF
    public function cetakPdf(Request $request)
    {
        $keyword = $request->keyword;

        $pelanggans = Pelanggan::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_pelanggan', 'like', "%{$keyword}%")
                  ->orWhere('kode_pelanggan', 'like', "%{$keyword}%")
                  ->orWhere('no_telepon', 'like', "%{$keyword}%");
            });
        })
        ->orderBy('nama_pelanggan', 'asc')
        ->get();

        $pdf = Pdf::loadView('pelanggan.pdf', compact('pelanggans'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-pelanggan.pdf');
    }

}