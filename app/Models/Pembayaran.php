<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'kode_pembayaran',
        'pelanggan_id',
        'layanan_id',
        'berat',
        'harga',
        'total_bayar',
        'jumlah_bayar',
        'tanggal_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
    ];

    protected $casts = [
        'berat' => 'decimal:2',
        'harga' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'tanggal_pembayaran' => 'date',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

   public function transaksi()
    {
    return $this->belongsTo(Transaksi::class);
    }

}
