<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama_barang',
        'ukuran',
        'varian',
        'harga',
        'stok',
        'deskripsi',
        'foto',
        'is_active',
    ];

    protected $casts = [
        'harga'     => 'float',
        'is_active' => 'boolean',
    ];

    // Produk yang ada di item keranjang
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // Produk yang ada di item transaksi
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    protected $appends = ['foto_url'];

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) return null;
        return asset('storage/' . $this->foto);
    }
}