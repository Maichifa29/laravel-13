<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel sudah dibuat sebelumnya secara manual.
        // Tidak perlu membuat tabel kembali.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Jangan menghapus tabel pembayaran yang sudah ada.
    }
};