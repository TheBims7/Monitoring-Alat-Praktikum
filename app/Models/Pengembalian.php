<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;
    protected $fillable = ['id_alat', 'id_peminjaman','waktu_pengembalian', 'keterlambatan'];
    protected $casts = ['waktu_pengembalian' => 'datetime',];
    protected $table = 'pengembalian';
    protected $primaryKey = 'id';

    public function alat()
    {
        return $this->belongsTo(Alatpraktikum::class, 'id_alat', 'id');
    }
    
    public function pinjam()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id');

    }
}
