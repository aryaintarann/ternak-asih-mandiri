<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;
    protected $table = 'pengeluaran';
    protected $primaryKey = 'id_pengeluaran';
    public $timestamps = true;
    protected $fillable = [
        'keterangan_pengeluaran',
        'nominal_pengeluaran',
        'tanggal_pengeluaran',
        'bukti_pengeluaran',
    ];
}
