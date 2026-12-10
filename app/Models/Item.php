<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'category_id', 'nama', 'deskripsi', 'harga_per_hari',
        'deposit', 'total_stok', 'foto', 'aktif',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
}
