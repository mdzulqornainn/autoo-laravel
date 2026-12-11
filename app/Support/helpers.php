<?php

/*
| Helper tampilan global (didaftarkan di composer.json → autoload.files).
*/

if (! function_exists('rupiah')) {
    /** 585000 → "Rp 585.000" */
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('angka')) {
    /** 45200 → "45.200" */
    function angka($angka): string
    {
        return number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    /** Tanggal format Indonesia singkat: "03 Nov 2026" */
    function tgl($tanggal): string
    {
        return $tanggal ? \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('d M Y') : '—';
    }
}
