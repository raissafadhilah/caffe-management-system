<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelanggan', 
        'nomor_meja',
        'menu',
        'jumlah',
        'total',
        'status'
    ];
    
}
