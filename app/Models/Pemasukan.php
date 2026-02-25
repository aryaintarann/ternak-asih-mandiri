<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    use HasFactory;
    protected $table = 'pemasukan';
    protected $primaryKey = 'id_pemasukan';
    public $timestamps = true;
    protected $fillable = [
        'keterangan_pemasukan',
        'nominal_pemasukan',
        'tanggal_pemasukan',
        'bukti_pemasukan',
    ];
}
