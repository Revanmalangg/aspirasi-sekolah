<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelaporan extends Model
{
    protected $table = 'input_aspirasis'; 

    protected $fillable = [
        'nis',
        'lokasi',
        'ket',
        'status',
        'user_id',
        'kategori_id',
        'foto'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'id', 'id');
    }
}