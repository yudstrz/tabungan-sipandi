<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'anak_binaan_id',
        'nominal',
        'metode',
        'bukti',
        'status',
        'pengirim',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function anakBinaan()
    {
        return $this->belongsTo(AnakBinaan::class);
    }
}
