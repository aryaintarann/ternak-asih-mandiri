<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBibit extends Model
{
    use HasFactory;
    protected $table = 'kategori_bibit';
    protected $primaryKey = 'id_kategori_bibit';
    public $timestamps = true;
    protected $fillable = [
        'nama_kategori_bibit'
    ];
}
