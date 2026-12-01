<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountVerificationTest extends TestCase
{
    use RefreshDatabase;

    // Membuat akun admin untuk pengujian
    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
        ]);
    }

    // Admin dapat melihat daftar peserta
    public function test_admin_can_view_users(): void
    {
        $admin = $this->createAdmin();

        User::factory()->count(3)->create([
            'role' => 'peserta',
        ]);

        $this->actingAs($admin)
            ->getJson('/admin/users')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    // Admin dapat memfilter peserta
    public function test_admin_can_filter_users(): void
    {
        $admin = $this->createAdmin();

        User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        User::factory()->create([
            'role' => 'peserta',
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->getJson('/admin/users?status=pending')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'pending');
    }

    // Admin dapat melihat detail peserta
    public function test_admin_can_view_user_detail(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'role' => 'peserta',
        ]);

        $this->actingAs($admin)
            ->getJson("/admin/users/{$user->id}")
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }

    // Admin dapat menerima akun peserta
    public function test_admin_can_approve_user(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'approved',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'approved');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'approved',
            'rejection_reason' => null,
        ]);
    }

    // Admin dapat menolak akun peserta
    public function test_admin_can_reject_user(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'rejected',
                'rejection_reason' => 'Data tidak lengkap.',
            ])
            ->assertOk();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'rejected',
            'rejection_reason' => 'Data tidak lengkap.',
        ]);
    }

    // Alasan penolakan wajib diisi
    public function test_rejection_reason_is_required(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'rejected',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('rejection_reason');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'pending',
        ]);
    }

    // Status verifikasi tidak boleh sembarangan
    public function test_invalid_status_is_rejected(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'invalid',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
    }

    // Peserta tidak dapat memverifikasi akun
    public function test_peserta_cannot_verify_user(): void
    {
        $peserta = User::factory()->create([
            'role' => 'peserta',
            'status' => 'approved',
        ]);

        $user = User::factory()->create([
            'status' => 'pending',
        ]);

        $this->actingAs($peserta)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'approved',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'pending',
        ]);
    }

    // Akun admin tidak dapat diverifikasi
    public function test_admin_account_cannot_be_verified(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$admin->id}/verify", [
                'status' => 'rejected',
                'rejection_reason' => 'Test',
            ])
            ->assertNotFound();
    }

    // Akun yang sudah diverifikasi tidak dapat diubah lagi
    public function test_verified_account_cannot_be_verified_again(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'rejected',
                'rejection_reason' => 'Test',
            ])
            ->assertStatus(409);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => 'approved',
        ]);
    }

    // Peserta memperoleh akses setelah akun diterima
    public function test_approved_user_can_access_peserta_dashboard(): void
    {
        $admin = $this->createAdmin();

        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        $this->actingAs($user)
            ->getJson('/peserta/dashboard')
            ->assertForbidden();

        $this->actingAs($admin)
            ->patchJson("/admin/users/{$user->id}/verify", [
                'status' => 'approved',
            ])
            ->assertOk();

        $this->actingAs($user->fresh())
            ->getJson('/peserta/dashboard')
            ->assertOk();
    }
}