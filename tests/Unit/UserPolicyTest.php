<?php

namespace Tests\Unit;

use App\Models\User;
use App\Policies\UserPolicy;
use PHPUnit\Framework\TestCase;

class UserPolicyTest extends TestCase
{
    public static function permissions(): array
    {
        $matrix = [
            'developerAccess' => [6], 'isAdmin' => [1, 6],
            'notWarehouse' => [1, 2, 4, 5, 6], 'notFinance' => [1, 2, 3, 6],
            'staffAccess' => [1, 2, 6], 'financeAccess' => [1, 4, 6],
            'isFinance' => [1, 4, 6], 'warehouseAccess' => [1, 3, 6],
            'isMasterAdmin' => [1, 6],
        ];
        $cases = [];
        foreach ($matrix as $permission => $allowed) {
            foreach ([1, 2, 3, 4, 5, 6, 99] as $role) {
                $cases["$permission-role-$role"] = [$permission, $role, in_array($role, $allowed, true)];
            }
        }

        return $cases;
    }

    /** @dataProvider permissions */
    public function test_permission_matrix(string $permission, int $role, bool $allowed): void
    {
        $user = new User(['role_id' => $role, 'isMasterAdmin' => false]);
        $this->assertSame($allowed, (new UserPolicy())->$permission($user));
    }

    public function test_master_admin_flag_grants_master_access_but_not_developer_access(): void
    {
        $user = new User(['role_id' => 2, 'isMasterAdmin' => true]);
        $policy = new UserPolicy();
        $this->assertTrue((bool) $policy->isMasterAdmin($user));
        $this->assertFalse($policy->developerAccess($user));
    }
}
