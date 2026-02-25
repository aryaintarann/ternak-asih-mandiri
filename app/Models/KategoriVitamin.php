<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriVitamin extends Model
{
    use HasFactory;
    protected $table = 'kategori_vitamin';
    protected $primaryKey = 'id_kategori_vitamin';
    public $timestamps = true;
    protected $fillable = [
        'nama_kategori_vitamin'
    ];
}
