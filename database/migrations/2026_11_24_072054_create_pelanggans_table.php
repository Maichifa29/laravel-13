<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            $table->string('kode_pelanggan', 9)->unique()->change();
            $table->string('nama_pelanggan', 50)->change();
            $table->string('no_telepon', 13)->change();
        });
    }

    public function down(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            $table->string('kode_pelanggan', 9)->change();
            $table->string('nama_pelanggan', 50)->change();
            $table->string('no_telepon', 13)->change();
        });
    }
};
