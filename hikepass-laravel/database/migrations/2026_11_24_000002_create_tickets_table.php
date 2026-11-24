<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel tiket pendakian HikePass.
 * Data pemesanan tiket yang dikelola admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama_pendaki');
            $table->string('gunung');
            $table->string('jalur');
            $table->date('tanggal');
            $table->unsignedInteger('jumlah_pendaki')->default(1);
            $table->unsignedInteger('harga')->default(0);
            $table->string('status', 15)->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
