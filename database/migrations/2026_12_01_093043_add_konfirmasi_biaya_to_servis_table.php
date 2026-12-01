<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servis', function (Blueprint $table) {
            if (!Schema::hasColumn('servis', 'status_konfirmasi_biaya')) {
                $table->string('status_konfirmasi_biaya', 40)->nullable()->after('total_biaya');
            }
            if (!Schema::hasColumn('servis', 'catatan_biaya')) {
                $table->string('catatan_biaya', 255)->nullable()->after('status_konfirmasi_biaya');
            }
        });
    }

    public function down(): void
    {
        Schema::table('servis', function (Blueprint $table) {
            if (Schema::hasColumn('servis', 'catatan_biaya')) {
                $table->dropColumn('catatan_biaya');
            }
            if (Schema::hasColumn('servis', 'status_konfirmasi_biaya')) {
                $table->dropColumn('status_konfirmasi_biaya');
            }
        });
    }
};
