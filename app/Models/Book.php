<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok', 'cover',
    ];

    // Lokasi file di server tidak dikirim ke client
    protected $hidden = ['cover'];

    // Tambahan field di JSON: alamat untuk membuka cover
    protected $appends = ['cover_url'];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // URL cover, null jika buku tidak punya cover
    protected function coverUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->cover
                ? url("/api/books/{$this->id}/cover")
                : null
        );
    }
}