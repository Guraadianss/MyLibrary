<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = ['judul', 'penulis', 'tahun_terbit', 'kategori_id', 'stok', 'cover'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
