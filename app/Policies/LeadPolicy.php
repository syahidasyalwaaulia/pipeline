<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'sales';
    }

    public function view(User $user, Lead $lead): bool
    {
        return $user->role === 'admin' || $user->role === 'sales';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin' || $user->role === 'sales';
    }

    public function update(User $user, Lead $lead): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'sales' && $lead->assigned_to === $user->id;
    }

    public function delete(User $user, Lead $lead): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'sales' && $lead->assigned_to === $user->id;
    }
}
