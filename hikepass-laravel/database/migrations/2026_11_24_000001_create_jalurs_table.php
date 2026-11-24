<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel jalur pendakian HikePass.
 * Menyimpan data jalur beserta kuota harian dan harga tiketnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jalurs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('gunung')->default('');
            $table->unsignedInteger('kuota')->default(0);
            $table->unsignedInteger('terpakai')->default(0);
            $table->unsignedInteger('harga')->default(0);
            $table->string('status', 10)->default('Open');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jalurs');
    }
};
