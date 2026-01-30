<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Produk extends Model
{
    //

    protected $table = 'produk';
    use HasFactory;

    protected $fillable = [
        'id_produk',
        'nama_produk',
        'kategori_id',
        'harga',
        'status_id'
    ];

    public function Kategori() {
        return $this->belongsTo(Kategori::class);
    }

    public function Status() {
        return $this->belongsTo(Status::class);
    }
}
