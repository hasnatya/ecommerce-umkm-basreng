<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'address_id',
        'alamat_pengiriman',
        'provinsi_pengiriman',
        'kabupaten_pengiriman',
        'kecamatan_pengiriman',
        'kelurahan_pengiriman',
        'district_id_pengiriman',
        'jumlah_harga',
        'biaya_ongkir',
        'total_harga',
        'kurir',
        'layanan_kurir',
        'status',
    ];

    protected $casts = [
        'jumlah_harga' => 'float',
        'biaya_ongkir' => 'float',
        'total_harga'  => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}