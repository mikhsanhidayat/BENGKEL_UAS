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
        Schema::create('paddocks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_paddock')->unique(); // Paddock 01, Paddock 02
            $table->enum('status', ['idle', 'busy'])->default('idle');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paddocks');
    }
};
