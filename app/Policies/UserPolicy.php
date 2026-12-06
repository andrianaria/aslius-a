<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    protected function hasDeveloperAccess(User $user): bool
    {
        return $user->role_id === 6;
    }

    public function developerAccess(User $user): bool
    {
        return $this->hasDeveloperAccess($user);
    }

    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function isAdmin(User $user) // only superadmin can access
    {
        // dd($user['role_id'] === 1);
        // Check if the user has the necessary role or permission to manage teams.
        return $user['role_id'] === 1 || $this->hasDeveloperAccess($user); // Replace 'admin' with your actual role or permission check.
    }

    public function notWarehouse(User $user) // all roles except warehouse
    {
        return $user['role_id'] === 1 || $user['role_id'] === 2 || $user['role_id'] === 4 || $user['role_id'] === 5 || $this->hasDeveloperAccess($user); // Replace 'admin' with your actual role or permission check.
    }

    public function notFinance(User $user)  // all roles except finance and admin master
    {
        return $user['role_id'] === 1 || $user['role_id'] === 2 || $user['role_id'] === 3 || $this->hasDeveloperAccess($user); // Replace 'admin' with your actual role or permission check.
    }

    public function staffAccess(User $user) // only for staff admin
    {
        return $user['role_id'] === 1 || $user['role_id'] === 2 || $this->hasDeveloperAccess($user); // Replace 'admin' with your actual role or permission check.
    }

    public function financeAccess(User $user) // only for finance
    {
        return $user['role_id'] === 1 || $user['role_id'] === 4 || $this->hasDeveloperAccess($user); // Replace 'admin' with your actual role or permission check.
    }

    public function isFinance(User $user) // finance role and admin
    {
        return $user['role_id'] === 1 || $user['role_id'] === 4 || $this->hasDeveloperAccess($user);
    }

    public function warehouseAccess(User $user) // only for warehouse
    {
        return $user['role_id'] === 1 || $user['role_id'] === 3 || $this->hasDeveloperAccess($user); // Replace 'admin' with your actual role or permission check.
    }

    public function isMasterAdmin(User $user) // only for master admin
    {
        return $user->role_id === 1 || $user->isMasterAdmin || $this->hasDeveloperAccess($user); // only master admin role
    }
}
