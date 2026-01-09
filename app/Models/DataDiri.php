<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataDiri extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'nisn',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_sekolah',
        'no_hp',
        'alamat',
    ];
}
