<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('pengaturans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_usaha')->default('LaundryKu');
        $table->string('logo')->nullable();
        $table->string('no_telepon', 20)->nullable();
        $table->string('email')->nullable();
        $table->text('alamat')->nullable();
        $table->text('deskripsi')->nullable();
        $table->string('footer_nota')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};