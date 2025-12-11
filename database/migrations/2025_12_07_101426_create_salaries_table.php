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
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('bulan'); // contoh format: 2025-01 atau Januari 2025
            $table->integer('gaji_pokok')->default(0);
            $table->integer('tunjangan_bpjs')->default(0);
            $table->integer('tunjangan_thr')->default(0);
            $table->integer('potongan')->default(0);
            $table->integer('total')->default(0);
            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salaries');
    }
};
