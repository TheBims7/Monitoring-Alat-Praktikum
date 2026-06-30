<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alatpraktikum extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'nama_alat', 'stok', 'status'];
    protected $table = 'alatpraktikum';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
}
