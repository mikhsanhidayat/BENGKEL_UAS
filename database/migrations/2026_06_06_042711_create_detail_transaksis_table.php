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
        Schema::create('detail_transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
            $table->enum('item_type', ['jasa', 'sparepart']);
            $table->foreignId('jasa_id')->nullable()->constrained('jasas')->onDelete('set null');
            $table->foreignId('sparepart_id')->nullable()->constrained('spareparts')->onDelete('set null');
            $table->double('harga_satuan')->default(0);
            $table->integer('kuantitas')->default(1);
            $table->double('subtotal')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksis');
    }
};
