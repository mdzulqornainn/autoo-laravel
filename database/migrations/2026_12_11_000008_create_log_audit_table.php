<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Log audit yang diisi trigger. Sengaja tanpa FK agar log tidak ikut hilang. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_audit', function (Blueprint $table) {
            $table->id();
            $table->string('tabel', 50);
            $table->enum('aksi', ['INSERT', 'UPDATE', 'DELETE']);
            $table->unsignedBigInteger('id_data');
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->dateTime('waktu')->useCurrent();   // DEFAULT CURRENT_TIMESTAMP

            $table->index(['tabel', 'id_data'], 'idx_log_audit_data');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_audit');
    }
};
