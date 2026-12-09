
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->string('kode_pembayaran', 30)->unique();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->restrictOnDelete();

            $table->foreignId('layanan_id')
                ->constrained('layanans')
                ->restrictOnDelete();

            $table->decimal('berat', 8, 2);
            $table->decimal('harga', 12, 2);
            $table->decimal('total_bayar', 12, 2);

            $table->date('tanggal_pembayaran');

            $table->enum('metode_pembayaran', [
                'Tunai',
                'Transfer',
                'QRIS'
            ]);

            $table->enum('status_pembayaran', [
                'Belum Lunas',
                'Lunas'
            ])->default('Belum Lunas');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
