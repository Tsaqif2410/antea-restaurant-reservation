<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // Kolom yang boleh diisi.
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'is_available',
    ];

    // Menu dimiliki oleh satu kategori.
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}