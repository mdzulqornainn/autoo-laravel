<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Tabel kendaraan: 1 sopir → 0..N kendaraan, 1 kendaraan → maks. 1 sopir. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor', 12)->unique('uq_kendaraan_plat');
            $table->string('merk', 50);
            $table->string('model', 50);
            $table->enum('jenis', ['motor', 'mobil']);
            $table->unsignedSmallInteger('tahun');
            $table->unsignedBigInteger('sopir_id')->nullable();
            $table->unsignedInteger('km_terakhir')->default(0);
            $table->timestamps();

            // FK: bila sopir dihapus, kendaraan tetap ada (sopir_id → NULL)
            $table->foreign('sopir_id', 'fk_kendaraan_sopir')
                ->references('id')->on('users')
                ->nullOnDelete()->cascadeOnUpdate();
        });

        // Schema Builder Laravel 10 belum punya ->check(), jadi CHECK
        // ditambahkan lewat DDL mentah (statis, tanpa input pengguna).
        DB::statement('ALTER TABLE kendaraan ADD CONSTRAINT ck_kendaraan_tahun CHECK (tahun BETWEEN 1990 AND 2100)');
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
