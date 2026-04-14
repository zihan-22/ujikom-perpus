<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
    'judul',
    'penulis',
    'penerbit',
    'kategori',
    'cover',
    'halaman',
    'deskripsi',
    'stok'
];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
