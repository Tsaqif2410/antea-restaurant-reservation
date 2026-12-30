<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Kolom yang boleh diisi melalui proses mass assignment.
    protected $fillable = [
        'name',
        'description',
    ];

    // Satu kategori dapat memiliki banyak menu.
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}