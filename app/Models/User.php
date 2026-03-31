<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nik',
        'alamat',
        'bukti',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function children()
    {
        return $this->belongsToMany(AnakBinaan::class, 'user_anak_binaan');
    }
}
