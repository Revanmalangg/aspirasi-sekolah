<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $table = 'aspirasis';
    protected $fillable = ['id', 'feedback', 'kategori_id']; 

    public function pelaporan()
    {
        return $this->belongsTo(Pelaporan::class, 'id', 'id');
    }
}