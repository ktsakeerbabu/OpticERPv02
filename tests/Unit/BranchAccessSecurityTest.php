<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class BranchAccessSecurityTest extends TestCase
{
    public function test_single_location_user_cannot_access_another_branch(): void
    {
        $user = new User(['role' => 'user', 'location_type' => 'one', 'branch_id' => 1]);
        $this->assertTrue($user->canAccessBranch(1));
        $this->assertFalse($user->canAccessBranch(2));
    }

    public function test_administrator_can_access_other_branches(): void
    {
        $user = new User(['role' => 'admin', 'branch_id' => 1]);
        $this->assertTrue($user->canAccessBranch(2));
    }
}
