<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserUuidAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_uses_uuid_primary_key_and_role_enum(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Cliente,
        ]);

        $this->assertTrue(Str::isUuid($user->id));
        $this->assertSame('string', $user->getKeyType());
        $this->assertFalse($user->getIncrementing());
        $this->assertSame(UserRole::Cliente, $user->role);
    }
}
