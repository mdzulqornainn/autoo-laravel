<?php

namespace App\Policies;

use App\Models\Kendaraan;
use App\Models\Servis;
use App\Models\User;

/**
 * Aturan akses transaksi servis (AB-28, AB-29):
 * - admin   : semua aksi
 * - sopir   : lihat & catat servis HANYA untuk kendaraan yang dipegangnya;
 *             tidak boleh edit/hapus.
 */
class ServisPolicy
{
    public function viewAny(User $user): bool
    {
        return true;   // daftar sudah difilter dengan scope Servis::milik()
    }

    public function view(User $user, Servis $servis): bool
    {
        return $user->isAdmin() || $servis->kendaraan?->sopir_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    /** Dipakai saat menyimpan: sopir hanya boleh mencatat untuk kendaraannya sendiri. */
    public function createFor(User $user, Kendaraan $kendaraan): bool
    {
        return $user->isAdmin() || $kendaraan->sopir_id === $user->id;
    }

    public function update(User $user, Servis $servis): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Servis $servis): bool
    {
        return $user->isAdmin();
    }
}
