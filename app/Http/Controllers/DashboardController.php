<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Pengaturan;

class DashboardController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        // TOTAL PELANGGAN
        $totalPelanggan = Schema::hasTable('pelanggans')
            ? DB::table('pelanggans')->count()
            : 0;

        // CEK KOLOM TRANSAKSI
        $adaTransaksi = Schema::hasTable('transaksis');

        $kolomTanggal = null;
        $kolomStatus = null;
        $kolomTotal = null;
        $kolomKode = null;

        if ($adaTransaksi) {
            foreach (['tanggal_transaksi', 'created_at'] as $kolom) {
                if (Schema::hasColumn('transaksis', $kolom)) {
                    $kolomTanggal = $kolom;
                    break;
                }
            }

            foreach (['status_transaksi', 'status'] as $kolom) {
                if (Schema::hasColumn('transaksis', $kolom)) {
                    $kolomStatus = $kolom;
                    break;
                }
            }

            foreach (['total_harga', 'total_bayar', 'total'] as $kolom) {
                if (Schema::hasColumn('transaksis', $kolom)) {
                    $kolomTotal = $kolom;
                    break;
                }
            }

            foreach (['kode_transaksi'] as $kolom) {
                if (Schema::hasColumn('transaksis', $kolom)) {
                    $kolomKode = $kolom;
                    break;
                }
            }
        }

        // TOTAL TRANSAKSI BULAN INI
        $totalTransaksi = 0;

        if ($adaTransaksi) {
            $queryTransaksi = DB::table('transaksis');

            if ($kolomTanggal) {
                $queryTransaksi->whereMonth($kolomTanggal, $bulan)
                    ->whereYear($kolomTanggal, $tahun);
            }

            $totalTransaksi = $queryTransaksi->count();
        }

        // TRANSAKSI SEDANG DIPROSES
        $sedangDiproses = 0;

        if ($adaTransaksi && $kolomStatus) {
            $sedangDiproses = DB::table('transaksis')
                ->whereIn(DB::raw("LOWER($kolomStatus)"), [
                    'diproses',
                    'proses',
                    'sedang diproses',
                    'dalam proses',
                ])
                ->count();
        }

        // PENDAPATAN BULAN INI
        $pendapatan = 0;

        if (
            Schema::hasTable('pembayarans') &&
            Schema::hasColumn('pembayarans', 'total_bayar')
        ) {
            $queryPendapatan = DB::table('pembayarans');

            if (Schema::hasColumn('pembayarans', 'tanggal_pembayaran')) {
                $queryPendapatan
                    ->whereMonth('tanggal_pembayaran', $bulan)
                    ->whereYear('tanggal_pembayaran', $tahun);
            } elseif (Schema::hasColumn('pembayarans', 'created_at')) {
                $queryPendapatan
                    ->whereMonth('created_at', $bulan)
                    ->whereYear('created_at', $tahun);
            }

            if (Schema::hasColumn('pembayarans', 'status_pembayaran')) {
                $queryPendapatan->whereIn(
                    DB::raw('LOWER(status_pembayaran)'),
                    ['lunas', 'dibayar', 'selesai']
                );
            }

            $pendapatan = $queryPendapatan->sum('total_bayar');
        }

        // LIMA TRANSAKSI TERBARU
        $transaksiTerbaru = collect();

        if ($adaTransaksi) {
            $query = DB::table('transaksis as t');

            $query->select('t.id');

            if ($kolomKode) {
                $query->addSelect("t.$kolomKode as kode_transaksi");
            } else {
                $query->addSelect(DB::raw("CONCAT('TRX-', t.id) as kode_transaksi"));
            }

            if ($kolomTotal) {
                $query->addSelect("t.$kolomTotal as total_harga");
            } else {
                $query->addSelect(DB::raw('0 as total_harga'));
            }

            if ($kolomStatus) {
                $query->addSelect("t.$kolomStatus as status");
            } else {
                $query->addSelect(DB::raw("'Belum ditentukan' as status"));
            }

            if ($kolomTanggal) {
                $query->addSelect("t.$kolomTanggal as tanggal_transaksi");
            } else {
                $query->addSelect(DB::raw('NULL as tanggal_transaksi'));
            }

            // RELASI PELANGGAN
            if (
                Schema::hasColumn('transaksis', 'pelanggan_id') &&
                Schema::hasTable('pelanggans') &&
                Schema::hasColumn('pelanggans', 'nama_pelanggan')
            ) {
                $query->leftJoin(
                    'pelanggans as p',
                    't.pelanggan_id',
                    '=',
                    'p.id'
                );

                $query->addSelect('p.nama_pelanggan');
            } else {
                $query->addSelect(DB::raw("'Pelanggan' as nama_pelanggan"));
            }

            // RELASI LAYANAN
            if (
                Schema::hasColumn('transaksis', 'layanan_id') &&
                Schema::hasTable('layanans') &&
                Schema::hasColumn('layanans', 'nama_layanan')
            ) {
                $query->leftJoin(
                    'layanans as l',
                    't.layanan_id',
                    '=',
                    'l.id'
                );

                $query->addSelect('l.nama_layanan');
            } else {
                $query->addSelect(DB::raw("'Layanan' as nama_layanan"));
            }

            $transaksiTerbaru = $query
                ->orderByDesc('t.id')
                ->limit(5)
                ->get();
        }

        return view('dashboard.index', compact(
            'totalPelanggan',
            'totalTransaksi',
            'sedangDiproses',
            'pendapatan',
            'transaksiTerbaru',
            'pengaturan'
        ));
    }
}
