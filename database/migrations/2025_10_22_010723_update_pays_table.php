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
      Schema::table('pays', function (Blueprint $table) {
        $table->unsignedBigInteger('user_id')->after('id');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->decimal('gaji_pokok', 12, 2)->after('user_id');
        $table->decimal('tunjangan', 12, 2)->after('gaji_pokok')->nullable();
        $table->decimal('potongan', 12, 2)->after('tunjangan')->nullable();
        $table->decimal('total_gaji', 12, 2)->after('potongan');
        $table->string('bulan', 20)->after('total_gaji');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pays', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn(['user_id', 'gaji_pokok', 'tunjangan', 'potongan', 'total_gaji', 'bulan']);
        });
    }
};
