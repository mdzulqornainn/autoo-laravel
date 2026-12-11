<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder memakai file SQL yang sama dengan import manual
     * (database/sql/02_seed.sql), sehingga data di aplikasi dan di
     * lampiran SQL selalu identik. DB::unprepared() menjalankan banyak
     * statement sekaligus; aman karena isi file statis (bukan input pengguna).
     */
    public function run(): void
    {
        DB::unprepared(file_get_contents(database_path('sql/02_seed.sql')));
    }
}
