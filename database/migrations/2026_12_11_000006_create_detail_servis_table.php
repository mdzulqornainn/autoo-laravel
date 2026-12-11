<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Tabel asosiatif M:N servis ↔ jenis_servis (PK komposit). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_servis', function (Blueprint $table) {
            $table->unsignedBigInteger('servis_id');
            $table->unsignedBigInteger('jenis_servis_id');
            $table->decimal('biaya_jasa', 12, 2);

            $table->primary(['servis_id', 'jenis_servis_id']);

            // CASCADE: detail ikut terhapus bersama header
            $table->foreign('servis_id', 'fk_ds_servis')
                ->references('id')->on('servis')->cascadeOnDelete()->cascadeOnUpdate();
            // RESTRICT: jenis servis yang pernah dipakai tidak bisa dihapus
            $table->foreign('jenis_servis_id', 'fk_ds_jenis')
                ->references('id')->on('jenis_servis')->restrictOnDelete()->cascadeOnUpdate();
        });

        DB::statement('ALTER TABLE detail_servis ADD CONSTRAINT ck_detail_servis_biaya CHECK (biaya_jasa >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_servis');
    }
};
