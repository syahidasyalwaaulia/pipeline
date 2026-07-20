<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'sales';
    }

    public function view(User $user, Quotation $quotation): bool
    {
        return $user->role === 'admin' || $user->role === 'sales';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'sales';
    }

    public function update(User $user, Quotation $quotation): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'sales' && $quotation->created_by === $user->id;
    }

    public function delete(User $user, Quotation $quotation): bool
    {
        return $user->role === 'admin';
    }
}
