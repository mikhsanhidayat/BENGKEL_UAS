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
        Schema::create('mekaniks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mekanik');
            $table->enum('status_hadir', ['hadir', 'absen'])->default('hadir');
            $table->enum('status_kerja', ['idle', 'busy'])->default('idle'); // Idle = Bisa ambil antrean
            $table->double('total_komisi')->default(0); // Penampung rapot/komisi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mekaniks');
    }
};
