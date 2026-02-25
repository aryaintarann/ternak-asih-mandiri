<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vitamin extends Model
{
    use HasFactory;
    protected $table = 'vitamin';
    protected $primaryKey = 'id_vitamin';
    public $timestamps = true;
    protected $fillable = [
        'id_kategori_vitamin',
       
        'nama_vitamin',
        'deskripsi_vitamin',
        'supplier',
        'stok_vitamin',
        
        'biaya_vitamin',
        
    ];
}
