<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Header transaksi servis (1 baris = 1 nota). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis', function (Blueprint $table) {
            $table->id();
            $table->string('no_servis', 20)->unique('uq_servis_no');
            $table->unsignedBigInteger('kendaraan_id');
            $table->unsignedBigInteger('bengkel_id');
            $table->unsignedBigInteger('dicatat_oleh');
            $table->date('tanggal');
            $table->unsignedInteger('km_servis')->default(0);
            $table->decimal('total_biaya', 14, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();

            // RESTRICT: master yang sudah punya riwayat servis tidak bisa dihapus
            $table->foreign('kendaraan_id', 'fk_servis_kendaraan')
                ->references('id')->on('kendaraan')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('bengkel_id', 'fk_servis_bengkel')
                ->references('id')->on('bengkel')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('dicatat_oleh', 'fk_servis_pencatat')
                ->references('id')->on('users')->restrictOnDelete()->cascadeOnUpdate();

            $table->index('tanggal', 'idx_servis_tanggal');
            $table->index(['kendaraan_id', 'tanggal'], 'idx_servis_kendaraan_tanggal');
        });

        DB::statement('ALTER TABLE servis ADD CONSTRAINT ck_servis_total CHECK (total_biaya >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
