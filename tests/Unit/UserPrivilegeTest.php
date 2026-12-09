<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserPrivilegeTest extends TestCase
{
    public function test_super_admin_role_helper_returns_expected_boolean(): void
    {
        $superAdmin = new User(['role' => 'super-admin']);
        $regularAdmin = new User(['role' => 'admin']);

        $this->assertTrue($superAdmin->isSuperAdmin());
        $this->assertFalse($regularAdmin->isSuperAdmin());
    }

    public function test_user_module_privilege_evaluation(): void
    {
        $admin = new User([
            'role' => 'admin',
            'privileges' => [
                'publikasi' => true,
                'digital_library' => false,
            ],
        ]);

        $this->assertTrue($admin->hasPrivilege('publikasi'));
        $this->assertFalse($admin->hasPrivilege('digital_library'));
        $this->assertFalse($admin->hasPrivilege('join_us'));
    }
}
