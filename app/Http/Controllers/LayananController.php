<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Menampilkan data layanan
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $layanans = Layanan::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_layanan', 'like', "%{$keyword}%")
                  ->orWhere('nama_layanan', 'like', "%{$keyword}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('layanan.index', compact('layanans'));
    }

    // Form tambah layanan
    public function create()
    {
        return view('layanan.create');
    }

    // Simpan layanan
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'estimasi' => 'required|integer|min:1',
        ]);

        do {
            $kode = 'LYN' . str_pad(
                random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );
        } while (Layanan::where('kode_layanan', $kode)->exists());

        Layanan::create([
            'kode_layanan' => $kode,
            'nama_layanan' => $request->nama_layanan,
            'harga' => $request->harga,
            'estimasi' => $request->estimasi,
        ]);

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan!');
    }

    // Form edit layanan
    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    // Update layanan
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'estimasi' => 'required|integer|min:1',
        ]);

        $layanan->update($request->only([
            'nama_layanan',
            'harga',
            'estimasi',
        ]));

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui!');
    }

    // Hapus layanan
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil dihapus!');
    }
}
