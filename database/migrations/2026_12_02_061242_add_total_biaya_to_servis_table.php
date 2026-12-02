<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servis', function (Blueprint $table) {
            if (!Schema::hasColumn('servis', 'total_biaya')) {
                $table->decimal('total_biaya', 15, 2)->nullable()->after('keluhan_kerusakan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('servis', function (Blueprint $table) {
            if (Schema::hasColumn('servis', 'total_biaya')) {
                $table->dropColumn('total_biaya');
            }
        });
    }
};
