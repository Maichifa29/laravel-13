<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            $pengaturan = new Pengaturan();
            $pengaturan->nama_usaha = 'LaundryKu';
            $pengaturan->footer_nota =
                'Terima kasih telah menggunakan layanan kami.';
            $pengaturan->save();
        }

        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'footer_nota' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            $pengaturan = new Pengaturan();
        }

        $pengaturan->nama_usaha = $validated['nama_usaha'];
        $pengaturan->no_telepon = $validated['no_telepon'] ?? null;
        $pengaturan->email = $validated['email'] ?? null;
        $pengaturan->alamat = $validated['alamat'] ?? null;
        $pengaturan->deskripsi = $validated['deskripsi'] ?? null;
        $pengaturan->footer_nota = $validated['footer_nota'] ?? null;

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');

            if (!$file->isValid()) {
                return back()
                    ->withInput()
                    ->withErrors(['logo' => 'File logo gagal diunggah. Silakan coba file lain.']);
            }

            $logoLama = $pengaturan->logo;

            $pathLogo = $file->store('logo', 'public');

            if (!$pathLogo) {
                return back()
                    ->withInput()
                    ->withErrors(['logo' => 'Gagal menyimpan logo ke folder penyimpanan.']);
            }

            $pengaturan->logo = $pathLogo;
        }

        $pengaturan->save();

        if (isset($logoLama) && !empty($logoLama)) {
            Storage::disk('public')->delete($logoLama);
        }

        return redirect()
            ->route('pengaturan.index')
            ->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
