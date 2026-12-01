<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    // Admin dapat mengakses dashboard admin
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
             ->getJson('/admin/dashboard')
             ->assertOk();
    }

    // Peserta tidak dapat mengakses dashboard admin
    public function test_peserta_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'approved',
        ]);

        $this->actingAs($user)
             ->getJson('/admin/dashboard')
             ->assertForbidden();
    }

    // Admin tidak dapat mengakses dashboard peserta
    public function test_admin_cannot_access_peserta_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
             ->getJson('/peserta/dashboard')
             ->assertForbidden();
    }

    // Peserta approved dapat mengakses dashboard
    public function test_approved_user_can_access_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'approved',
        ]);

        $this->actingAs($user)
             ->getJson('/peserta/dashboard')
             ->assertOk();
    }

    // Peserta pending tidak dapat mengakses dashboard
    public function test_pending_user_cannot_access_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
             ->getJson('/peserta/dashboard')
             ->assertForbidden();
    }

    // Peserta rejected tidak dapat mengakses dashboard
    public function test_rejected_user_cannot_access_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'rejected',
        ]);

        $this->actingAs($user)
             ->getJson('/peserta/dashboard')
             ->assertForbidden();
    }

    // Peserta pending dapat melihat status akun
    public function test_pending_user_can_view_account_status(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
             ->getJson('/account-status')
             ->assertOk()
             ->assertJsonPath('status', 'pending');
    }

    // Peserta rejected dapat melihat alasan penolakan
    public function test_rejected_user_can_view_rejection_reason(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'rejected',
            'rejection_reason' => 'Data tidak lengkap.',
        ]);

        $this->actingAs($user)
             ->getJson('/account-status')
             ->assertOk()
             ->assertJsonPath('status', 'rejected')
             ->assertJsonPath(
                 'rejection_reason',
                 'Data tidak lengkap.'
             );
    }

    // Guest tidak dapat mengakses dashboard
    public function test_guest_cannot_access_dashboard(): void
    {
        $this->getJson('/admin/dashboard')
             ->assertUnauthorized();
    }
}