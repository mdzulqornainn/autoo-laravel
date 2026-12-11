<?php

namespace App\Policies;

use App\Models\Kendaraan;
use App\Models\User;

/**
 * Kendaraan: admin kelola semua; sopir hanya boleh melihat miliknya.
 */
class KendaraanPolicy
{
    public function view(User $user, Kendaraan $kendaraan): bool
    {
        return $user->isAdmin() || $kendaraan->sopir_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Kendaraan $kendaraan): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Kendaraan $kendaraan): bool
    {
        return $user->isAdmin();
    }
}
