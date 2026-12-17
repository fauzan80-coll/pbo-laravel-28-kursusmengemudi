<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_register_and_is_signed_in_to_the_member_portal(): void
    {
        $this->get(route('register.member'))
            ->assertOk()
            ->assertSee('Daftar Anggota')
            ->assertSee(route('login.member'));

        $this->post(route('register.member.store'), [
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.test',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
        ])->assertRedirect(route('member.dashboard'));

        $user = User::query()->where('email', 'nadia@example.test')->firstOrFail();
        $this->assertSame('member', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('secure-pass-123', $user->password);
    }

    public function test_member_registration_requires_confirmed_password_and_unique_email(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from(route('register.member'))
            ->post(route('register.member.store'), [
                'name' => 'New Member',
                'email' => 'existing@example.test',
                'password' => 'secure-pass-123',
                'password_confirmation' => 'different-pass-123',
            ])
            ->assertRedirect(route('register.member'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertSame(1, User::query()->count());
    }
}
