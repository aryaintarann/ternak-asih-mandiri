<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanVitamin extends Model
{
    use HasFactory;

    protected $table = 'catatan_vitamin';
    protected $primaryKey = 'id_catatan_vitamin';

    protected $fillable = [
        'id_vitamin',
        'jenis_vitamin',
        'dosis',
        'jumlah',
        'waktu',
    ];

    public function vitamin()
    {
        return $this->belongsTo(Vitamin::class, 'id_vitamin');
    }
}
