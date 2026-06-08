<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice')->unique();
            $table->enum('tipe_transaksi', ['penjualan_langsung', 'servis'])->default('servis');
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggans')->onDelete('set null'); // Nullable untuk penjualan langsung tanpa pelanggan
            $table->text('keluhan')->nullable();
            $table->foreignId('paddock_id')->nullable()->constrained('paddocks')->onDelete('set null');
            $table->foreignId('mekanik_id')->nullable()->constrained('mekaniks')->onDelete('set null');
            $table->enum('status_transaksi', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->double('total_bayar')->default(0);
            $table->double('total_komisi_mekanik')->default(0); // Hitungan komisi khusus nota ini
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
