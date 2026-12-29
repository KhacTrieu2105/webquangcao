<?php

namespace App\Policies;

use App\Models\AdvertisingBoard;
use App\Models\User;

class AdvertisingBoardPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSeller() || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSeller() || $user->isAdmin();
    }

    public function update(User $user, AdvertisingBoard $board): bool
    {
        return $user->isAdmin() || $board->seller_id === $user->id;
    }

    public function delete(User $user, AdvertisingBoard $board): bool
    {
        return $user->isAdmin() || $board->seller_id === $user->id;
    }

    public function approve(User $user): bool
    {
        return $user->isAdmin();
    }
}
