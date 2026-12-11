<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['booking_id', 'item_id', 'qty', 'harga_satuan', 'deposit_satuan'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}