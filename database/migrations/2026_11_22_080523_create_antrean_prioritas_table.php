<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('antrean_prioritas', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel utama 'servis' (sesuaikan nama tabel utamamu jika namanya 'tiket_servis')
            $table->foreignId('servis_id')->constrained('servis')->onDelete('cascade');

            // Angka urutan (1 = paling atas / pertama dikerjakan)
            $table->integer('urutan_prioritas')->default(1);

            // Catatan dari admin saat menandai urgent (opsional)
            $table->string('catatan_urgent')->nullable();

            // ID teknisi atau admin yang menyetujui prioritas
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();

            // Status pengerjaan di jalur prioritas
            $table->enum('status_prioritas', ['Menunggu Dikerjakan', 'Sedang Dikerjakan', 'Selesai'])->default('Menunggu Dikerjakan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrean_prioritas');
    }
};
