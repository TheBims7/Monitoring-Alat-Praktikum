<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $fillable = ['id_alat', 'nama_peminjam', 'mata_kuliah', 'waktu_peminjaman'];
    protected $casts = ['waktu_peminjaman' => 'datetime',];
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';

    public function alat()
    {
        return $this->belongsTo(Alatpraktikum::class, 'id_alat', 'id');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id');
    }
}
