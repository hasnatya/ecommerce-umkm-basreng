<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Item-item dalam keranjang
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    // Produk melalui pivot cart_items (many-to-many)
    public function products()
    {
        return $this->belongsToMany(Product::class, 'cart_items')
                    ->withPivot(['id', 'qty', 'harga_satuan', 'harga_total'])
                    ->withTimestamps();
    }

    // Total harga seluruh item di keranjang
    public function getTotalAttribute(): float
    {
        return $this->items->sum('harga_total');
    }
}

