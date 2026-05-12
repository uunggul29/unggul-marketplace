<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Tambahkan baris ini
    protected $fillable = [
        'number',
        'total_price',
        'status',
        'snap_token',
        'user_id'
    ];
}
