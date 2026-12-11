<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Tabel asosiatif M:N servis ↔ suku_cadang (PK komposit + generated column). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_suku_cadang', function (Blueprint $table) {
            $table->unsignedBigInteger('servis_id');
            $table->unsignedBigInteger('suku_cadang_id');
            $table->integer('qty');
            $table->decimal('harga_satuan', 12, 2);
            // GENERATED ALWAYS AS (qty * harga_satuan) STORED
            $table->decimal('subtotal', 14, 2)->storedAs('qty * harga_satuan');

            $table->primary(['servis_id', 'suku_cadang_id']);

            $table->foreign('servis_id', 'fk_dsc_servis')
                ->references('id')->on('servis')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('suku_cadang_id', 'fk_dsc_suku_cadang')
                ->references('id')->on('suku_cadang')->restrictOnDelete()->cascadeOnUpdate();
        });

        DB::statement('ALTER TABLE detail_suku_cadang ADD CONSTRAINT ck_dsc_qty CHECK (qty > 0)');
        DB::statement('ALTER TABLE detail_suku_cadang ADD CONSTRAINT ck_dsc_harga CHECK (harga_satuan >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_suku_cadang');
    }
};
