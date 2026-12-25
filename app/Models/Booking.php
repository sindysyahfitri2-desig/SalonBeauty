<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'layanan',
        'tanggal',
        'jam',
        'nama',
        'no_telepon',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status',
    ];
}