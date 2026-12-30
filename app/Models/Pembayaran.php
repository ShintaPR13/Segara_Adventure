<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['booking_id', 'metode', 'nominal', 'tanggal', 'bukti', 'terverifikasi_pada'];

    protected $casts = ['tanggal' => 'date', 'terverifikasi_pada' => 'datetime'];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}