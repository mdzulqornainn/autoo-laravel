<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Katalog jenis pekerjaan servis + interval pengingat. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_servis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique('uq_jenis_servis_nama');
            $table->unsignedSmallInteger('interval_hari');
            $table->decimal('biaya_jasa_standar', 12, 2)->default(0);
        });

        DB::statement('ALTER TABLE jenis_servis ADD CONSTRAINT ck_jenis_servis_interval CHECK (interval_hari > 0)');
        DB::statement('ALTER TABLE jenis_servis ADD CONSTRAINT ck_jenis_servis_biaya CHECK (biaya_jasa_standar >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_servis');
    }
};
