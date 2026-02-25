<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatatanPakan extends Model
{
    use HasFactory;

    protected $table = 'catatan_pakan';
    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_pakan',
        'jenis_pakan',
        'jumlah',
        'waktu',
    ];

    public function pakan()
    {
        return $this->belongsTo(Pakan::class, 'id_pakan');
    }
}
