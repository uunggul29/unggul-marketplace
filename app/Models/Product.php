<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Tambahkan baris ini untuk mengizinkan input data
    protected $fillable = [
        'name',
        'description',
        'price',
        'image'
    ];
}
