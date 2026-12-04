<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────────
        $admin = User::create([
            'username'      => 'admin',
            'email'         => 'admin@basreng.com',
            'password'      => Hash::make('password123'),
            'nama_lengkap'  => 'Administrator',
            'nomor_telepon' => '081200000000',
            'role'          => 'admin',
        ]);
        $admin->cart()->create();

        // ── User biasa ─────────────────────────────────────────────────────────
        $user = User::create([
            'username'      => 'budi',
            'email'         => 'budi@example.com',
            'password'      => Hash::make('password123'),
            'nama_lengkap'  => 'Budi Santoso',
            'nomor_telepon' => '081234567890',
            'role'          => 'user',
        ]);
        $user->cart()->create();

        // Alamat user
        UserAddress::create([
            'user_id'    => $user->id,
            'label'      => 'Rumah',
            'alamat'     => 'Jl. Kenanga No. 12',
            'kabupaten'  => 'Surabaya',
            'provinsi'   => 'Jawa Timur',
            'kecamatan' => 'Jambangan',
            'kelurahan' => 'Karah',
            'district_id' => 'dist_35.78.23.1002', 
            'is_default' => true,
        ]);

        UserAddress::create([
            'user_id'    => $user->id,
            'label'      => 'Kantor',
            'alamat'     => 'Jl. Raya Darmo No. 45',
            'kabupaten'  => 'Surabaya',
            'provinsi'   => 'Jawa Timur',
            'kecamatan' => 'Wonokromo',
            'kelurahan' => 'Wonokromo',
            'district_id' => 'dist_35.78.04.1001',
            'is_default' => false,
        ]);

        // ── Produk Basreng ─────────────────────────────────────────────────────
        $products = [
            [
                'nama_barang' => 'Crispy Chicken Skin Inferno',
                'ukuran' => '100g',
                'varian' => 'Spicy Crunch',
                'harga' => 29000,
                'stok' => 100,
                'foto' => '/gambar5.jpg'
            ],
            [
                'nama_barang' => 'Basreng Roasted Chili',
                'ukuran' => '100g',
                'varian' => 'Spicy Crunch',
                'harga' => 42000,
                'stok' => 100,
                'foto' => '/gambar1-1.jpg'
            ],
            [
                'nama_barang' => 'Macaroni Lava Crunch',
                'ukuran' => '100g',
                'varian' => 'Spicy Crunch',
                'harga' => 33000,
                'stok' => 80,
                'foto' => '/gambar1-2.jpg'
            ],
            [
                'nama_barang' => 'Crystal Chips Signature',
                'ukuran' => '250g',
                'varian' => 'Spicy Crunch',
                'harga' => 36000,
                'stok' => 60,
                'foto' => 'gambar1-3.jpg'
            ],
            [
                'nama_barang' => 'Crispy Chicken Skin Volcano',
                'ukuran' => '250g',
                'varian' => 'Spicy Crunch',
                'harga' => 48000,
                'stok' => 60,
                'foto' => 'gambar1_5.jpg'
            ],
            [
                'nama_barang' => 'Basreng Fiery Spice',
                'ukuran' => '250g',
                'varian' => 'Spicy Crunch',
                'harga' => 37000,
                'stok' => 60,
                'foto' => 'gambar1-5.jpg'
            ],
            [
                'nama_barang' => 'Macaroni Smoky Heat',
                'ukuran' => '250g',
                'varian' => 'Spicy Crunch',
                'harga' => 22000,
                'stok' => 60,
                'foto' => 'gambar1-8.jpg'
            ],
            [
                'nama_barang' => 'Crystal Chips Blazing Chili',
                'ukuran' => '250g',
                'varian' => 'Spicy Crunch',
                'harga' => 31000,
                'stok' => 60,
                'foto' => 'gambar1-6.jpg'
            ],
        ];

        foreach ($products as $p) {
            Product::create([
                'nama_barang' => $p['nama_barang'],
                'ukuran'      => $p['ukuran'],
                'varian'     => $p['varian'],
                'harga'       => $p['harga'],
                'stok'        => $p['stok'],
                'deskripsi'   => "Basreng {$p['varian']} ukuran {$p['ukuran']}. Renyah dan gurih!",
                'foto'        => 'products/' . $p['foto'],
                'is_active'   => true,
            ]);
        }
    }}