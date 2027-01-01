<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $primaryKey = 'id_user';
    public $timestamps = false;

    protected $fillable = [
        'nama_lengkap', 'email', 'password', 'no_telepon',
        'alamat', 'no_identitas', 'foto_identitas', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

        public function bookings()
    {
        // Mengikuti nama kolom yang dipakai relasi user() di Booking
        $kolom = (new \App\Models\Booking)->user()->getForeignKeyName();

        return $this->hasMany(\App\Models\Booking::class, $kolom, $this->getKeyName());
    }

}
