<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel users (admin & sopir). Disesuaikan dengan database/sql/01_schema.sql.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                                          // PK
            $table->string('name', 100);                           // NOT NULL
            $table->string('email', 150)->unique('uq_users_email'); // UNIQUE
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'sopir'])->default('sopir'); // ENUM + DEFAULT
            $table->string('no_hp', 20)->nullable();
            $table->boolean('aktif')->default(true);               // DEFAULT 1
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
