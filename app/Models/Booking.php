<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'tanggal_ambil', 'tanggal_kembali', 'lama_hari',
        'total_sewa', 'total_deposit', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_ambil'   => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function getKodeAttribute(): string
    {
        return 'SGR-' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    public function getTotalBayarAttribute(): int
    {
        return $this->total_sewa + $this->total_deposit;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'      => 'Menunggu konfirmasi',
            'dibayar'      => 'Dibayar',
            'diambil'      => 'Sedang disewa',
            'dikembalikan' => 'Selesai',
            'dibatalkan'   => 'Dibatalkan',
            default        => $this->status,
        };
    }
}