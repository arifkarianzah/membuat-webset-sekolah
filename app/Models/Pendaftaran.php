<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'asal_sekolah',
        'tahun_lulus',
        'jurusan_1',
        'jurusan_2',
        'nilai_rapor',
        'catatan',
    ];
}
