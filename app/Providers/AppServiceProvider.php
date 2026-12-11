<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai view kustom sesuai design system
        Paginator::defaultView('components.pagination');

        /*
         | View Composer: angka badge "Pengingat" di navbar.
         | Menghitung baris berstatus Terlambat dari VIEW v_status_pengingat.
         | Untuk sopir, dibatasi ke kendaraan miliknya (where sopir_id = ?).
         | Query Builder → prepared statement, nilai id dikirim sebagai binding.
         */
        View::composer('layouts.partials.navbar-app', function ($view) {
            $user = auth()->user();

            $jumlah = DB::table('v_status_pengingat')
                ->where('status', 'Terlambat')
                ->when($user->isSopir(), fn ($q) => $q->where('sopir_id', $user->id))
                ->count();

            $view->with('jumlahTerlambat', $jumlah);
        });
    }
}
