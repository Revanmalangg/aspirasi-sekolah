<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Nama tabel biasanya jamak (kategoris), pastikan sesuai database
    protected $table = 'kategoris'; 

    protected $fillable = ['ket_kategori'];
}