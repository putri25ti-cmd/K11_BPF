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
        Schema::create('servis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
            $table->string('nomor_tiket')->unique();
            $table->text('keluhan_kerusakan');
            $table->enum('status_servis', [
                'Menunggu Konfirmasi',
                'Silahkan Bawa HP',
                'Ditolak/Penuh',
                'Sedang Dikerjakan',
                'Selesai/Siap Diambil'
            ])->default('Menunggu Konfirmasi');
            $table->decimal('total_biaya', 10, 2)->nullable();
            $table->enum('status_pembayaran', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->enum('metode_pembayaran', ['Bayar di Tempat', 'Bayar di Awal'])->default('Bayar di Tempat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
