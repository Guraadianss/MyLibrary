<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori', 'keterangan'];

    /**
     * Get the books for the category.
     */
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}
