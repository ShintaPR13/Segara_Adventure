<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'category_id', 'nama', 'deskripsi', 'harga_per_hari',
        'deposit', 'total_stok', 'stok_perawatan', 'foto', 'aktif',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function stokTersedia($ambil, $kembali): int
    {
        $terpakai = BookingItem::where('item_id', $this->id)
            ->whereHas('booking', function ($q) use ($ambil, $kembali) {
                $q->whereNotIn('status', ['dibatalkan', 'dikembalikan'])
                ->where('tanggal_ambil', '<=', $kembali)
                ->where('tanggal_kembali', '>=', $ambil);
            })
            ->sum('qty');

        return max(0, $this->total_stok - $terpakai);
    }
}
