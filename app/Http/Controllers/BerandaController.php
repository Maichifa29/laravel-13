<?php

namespace App\Http\Controllers;

use App\Models\Layanan;

class BerandaController extends Controller
{
    public function index()
    {
        $layanans = Layanan::orderBy('nama_layanan', 'asc')->get();

        return view('pelanggan.beranda', compact('layanans'));
    }
}