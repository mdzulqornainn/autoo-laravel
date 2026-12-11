<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Master suku cadang beserta stok (stok tidak boleh negatif). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suku_cadang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique('uq_suku_cadang_kode');
            $table->string('nama', 100);
            $table->string('satuan', 20);
            $table->decimal('harga', 12, 2);
            $table->integer('stok')->default(0);
        });

        DB::statement('ALTER TABLE suku_cadang ADD CONSTRAINT ck_suku_cadang_harga CHECK (harga >= 0)');
        DB::statement('ALTER TABLE suku_cadang ADD CONSTRAINT ck_suku_cadang_stok CHECK (stok >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('suku_cadang');
    }
};
