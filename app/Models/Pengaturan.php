<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'kunci';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['kunci', 'nilai'];

    const BAWAAN = [
        'nama_usaha' => 'Sagara', 'jenis_usaha' => 'Penyewaan outdoor & camping',
        'whatsapp' => '', 'email' => '', 'alamat' => '',
        'durasi_minimum' => '1', 'batas_kembali' => '18:00', 'denda' => '20000',
        'deposit' => 'Tidak wajib', 'batas_bayar' => '24', 'identitas' => 'KTP / kartu identitas',
        'jam_buka' => '09:00', 'jam_tutup' => '18:00', 'hari_buka' => 'Senin–Minggu',
        'notif_pesanan' => '1', 'notif_kembali' => '1', 'notif_stok' => '0',
        'keluar_otomatis' => '30',
    ];

    public static function semua(): array
    {
        return array_merge(self::BAWAAN, self::pluck('nilai', 'kunci')->all());
    }
}