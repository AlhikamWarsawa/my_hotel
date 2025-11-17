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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->enum('jenis_kelamin', ['laki', 'perempuan']);
            $table->string('nomor_identitas', 16);
            $table->enum('tipe_kamar', ['standar', 'deluxe', 'family']);
            $table->integer('harga');
            $table->date('tanggal_pesan');
            $table->integer('durasi_menginap');
            $table->boolean('termasuk_breakfast');
            $table->integer('total_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
