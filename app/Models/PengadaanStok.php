<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengadaanStok extends Model
{
    use HasFactory;

    protected $table = 'pengadaan_stok';

    protected $fillable = [
        'user_id',
        'jenis',
        'jumlah',
        'keterangan',
        'status',
        'item_id',
        'bukti',
    ];


    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
