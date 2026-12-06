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
            $table->string('status_servis', 50)->default('Menunggu Konfirmasi');
            $table->decimal('total_biaya', 10, 2)->nullable();
            $table->string('status_konfirmasi_biaya', 40)->nullable();
            $table->string('catatan_biaya', 255)->nullable();
            $table->string('status_pembayaran', 50)->default('Belum Lunas');
            $table->string('metode_pembayaran', 50)->default('Bayar di Tempat');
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
