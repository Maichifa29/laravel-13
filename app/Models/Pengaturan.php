<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = [
    'nama_usaha',
    'logo',
    'no_telepon',
    'email',
    'alamat',
    'deskripsi',
    'footer_nota',
];
}
