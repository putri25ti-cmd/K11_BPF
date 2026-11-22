<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntreanPrioritas extends Model
{
    use HasFactory;

    protected $table = 'antrean_prioritas';

    protected $fillable = [
        'servis_id',
        'urutan_prioritas',
        'catatan_urgent',
        'disetujui_oleh',
        'status_prioritas',
    ];

    // Relasi balik ke tabel servis utama
    public function servis()
    {
        return $this->belongsTo(Servis::class, 'servis_id');
    }
}
