<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bibit extends Model
{
    use HasFactory;
    protected $table = 'bibit';
    protected $primaryKey = 'id_bibit';
    public $timestamps = true;
    protected $fillable = [
        'id_kategori_bibit',
       
        'nama_bibit',
        'deskripsi_bibit',
        'supplier',
        'gambar_bibit',
        
        'biaya_bibit',
        
    ];
}
