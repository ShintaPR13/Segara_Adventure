<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
        public static function dendaPerHari(): int
    {
        return (int) \App\Models\Pengaturan::semua()['denda'];
    }    
//const DENDA_PER_HARI = 20000; // sesuaikan dengan tarif Anda

    public function hariTerlambat(): int
    {
        return $this->tanggal_kembali->lt(today())
            ? (int) $this->tanggal_kembali->diffInDays(today())
            : 0;
    }

    protected static function booted(): void
    {
        static::updating(function (Booking $b) {
            if ($b->isDirty('status') && $b->status === 'dikembalikan') {
                $b->tanggal_dikembalikan = today()->toDateString();
                $b->denda = $b->hariTerlambat() * self::dendaPerHari();
            }
        });
    }
    protected $fillable = [
        'user_id', 'tanggal_ambil', 'tanggal_kembali', 'lama_hari',
        'total_sewa', 'total_deposit', 'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_ambil'   => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

        public function pembayaran()
    {
        return $this->hasOne(\App\Models\Pembayaran::class, 'booking_id');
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