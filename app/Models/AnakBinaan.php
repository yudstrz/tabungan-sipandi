<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnakBinaan extends Model
{
    use HasFactory;

    protected $table = 'anak_binaan';

    protected $fillable = [
        'nama',
        'nik',
        'alamat',
        'saldo',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function parents()
    {
        return $this->belongsToMany(User::class, 'user_anak_binaan');
    }

    public function pembelians()
    {
        return $this->hasMany(Pembelian::class);
    }
}
