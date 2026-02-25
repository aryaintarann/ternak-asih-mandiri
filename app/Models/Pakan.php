<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakan extends Model
{
    use HasFactory;
    protected $table = 'pakan';
    protected $primaryKey = 'id_pakan';
    public $timestamps = true;
    protected $fillable = [
        'id_kategori_pakan',

        'nama_pakan',
        'deskripsi_pakan',
        'supplier',
        'stok_pakan',

        'biaya_pakan',

    ];

    public function catatanPakan()
    {
        return $this->hasMany(CatatanPakan::class, 'id_pakan');
    }
}
