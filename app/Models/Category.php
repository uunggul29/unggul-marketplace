<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Mendapatkan semua produk yang termasuk dalam kategori ini.
     * Relasi One-to-Many: Satu kategori memiliki banyak produk.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products(): HasMany
    {
        // Pastikan di tabel products nanti kamu punya kolom category_id
        return $this->hasMany(Product::class);
    }
}
