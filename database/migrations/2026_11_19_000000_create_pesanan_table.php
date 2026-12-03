'<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('nomor_hp');
            $table->text('alamat_lengkap');
            $table->string('jenis_paket');
            $table->integer('kuantitas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
