<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('address_id')->constrained('user_addresses')->onDelete('restrict');

            // Snapshot alamat saat transaksi (agar tidak berubah jika alamat diedit)
            $table->text('alamat_pengiriman');
            $table->string('provinsi_pengiriman');
            $table->string ('kabupaten_pengiriman');
            $table->string('kecamatan_pengiriman');
            $table->string('kelurahan_pengiriman');

            $table->decimal('jumlah_harga', 12, 2);   // subtotal produk
            $table->decimal('biaya_ongkir', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2);    // jumlah_harga + biaya_ongkir

            // Info pengiriman dari Binderbyte
            $table->string('kurir')->nullable();
            $table->string('layanan_kurir')->nullable();

            $table->enum('status', [
                'pending',
                'paid',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending');

            $table->timestamps();
            $table->softDeletes();
        });

        // Detail item dalam transaksi
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->integer('qty');
            $table->decimal('harga_satuan', 12, 2); // snapshot harga saat transaksi
            $table->decimal('harga_total', 12, 2);  // harga_satuan * qty
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
};