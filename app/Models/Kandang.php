<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kandang extends Model
{
    use HasFactory;
    protected $table = 'kandang';
    protected $primaryKey = 'id_kandang';
    public $timestamps = true;
    protected $fillable = [
       
       
        'nama_kandang',
        'lokasi_kandang',
        'kapasitas_kandang',
        'gambar_kandang',
        
        'kondisi_kandang',
        
    ];
}
