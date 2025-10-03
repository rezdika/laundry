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
        $table->foreignId('id_outlet')->constrained('outlets')->onDelete('cascade');
        $table->foreignId('id_member')->constrained('members')->onDelete('cascade');
        $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
        $table->string('kode_invoice')->unique();
        $table->dateTime('tgl');
        $table->dateTime('batas_waktu');
        $table->dateTime('tgl_bayar')->nullable();
        $table->enum('status', ['baru', 'proses', 'selesai', 'diambil']);
        $table->enum('dibayar', ['dibayar', 'belum_dibayar']);
        $table->integer('biaya_tambahan')->default(0);
        $table->double('diskon')->default(0);
        $table->integer('pajak')->default(0);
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
