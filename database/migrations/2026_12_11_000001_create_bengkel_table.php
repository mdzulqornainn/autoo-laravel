<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabel master bengkel. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bengkel', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('alamat', 255);
            $table->string('no_telp', 20)->unique('uq_bengkel_no_telp');
            $table->string('kota', 60)->default('Bandar Lampung');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bengkel');
    }
};
