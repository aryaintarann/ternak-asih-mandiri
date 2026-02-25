<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanKondisiAyam extends Model
{
    use HasFactory;

    protected $table = 'catatan_kondisi_ayam';
    protected $primaryKey = 'id_catatan_kondisi';

    protected $fillable = [
        'id_kandang',
        'kesehatan',
        'pertumbuhan',
        'jumlah_kematian',
        'waktu',
    ];

    public function kandang()
    {
        return $this->belongsTo(Kandang::class, 'id_kandang');
    }
}
