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
       Schema::create('salary_transactions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('salary_id');
            $table->unsignedBigInteger('user_id');

            $table->integer('gaji_pokok');
            $table->integer('tunjangan_bpjs')->default(0);
            $table->integer('potongan')->default(0);

            $table->integer('total');

            $table->enum('status', ['pending', 'paid'])->default('pending');
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_transactions');
    }
};
