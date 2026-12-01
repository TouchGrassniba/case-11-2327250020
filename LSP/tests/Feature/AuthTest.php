<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // Test registrasi akun peserta
    public function test_peserta_can_register(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Peserta Test',
            'email' => 'peserta@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'phone' => '081234567890',
            'institution' => 'UMDP',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('users', [
            'email' => 'peserta@test.com',
            'role' => 'peserta',
            'status' => 'pending',
        ]);

        $user = User::where(
            'email', 'peserta@test.com'
        )->first();

        $this->assertTrue(
            Hash::check('Password123', $user->password)
        );
    }

    // Test manipulasi role dan status saat registrasi
    public function test_user_cannot_register_as_admin(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Peserta Test',
            'email' => 'peserta@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'phone' => '081234567890',
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('users', [
            'email' => 'peserta@test.com',
            'role' => 'peserta',
            'status' => 'pending',
        ]);
    }

    // Test email duplikat
    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'peserta@test.com',
        ]);

        $response = $this->postJson('/register', [
            'name' => 'Peserta Test',
            'email' => 'peserta@test.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'phone' => '081234567890',
        ]);

        $response->assertUnprocessable()
                 ->assertJsonValidationErrors('email');
    }

    // Test login admin
    public function test_admin_can_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
            'password' => 'Password123',
        ]);

        $response = $this->postJson('/login', [
            'email' => $admin->email,
            'password' => 'Password123',
        ]);

        $response->assertOk()
                 ->assertJsonPath('role', 'admin')
                 ->assertJsonPath(
                     'redirect',
                     route('admin.dashboard')
                 );

        $this->assertAuthenticatedAs($admin);
    }

    // Test password salah
    public function test_invalid_password_is_rejected(): void
    {
        $user = User::factory()->create([
            'password' => 'Password123',
        ]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'WrongPassword',
        ]);

        $response->assertUnprocessable()
                 ->assertJsonValidationErrors('email');

        $this->assertGuest();
    }

    // Test login peserta yang belum disetujui
    public function test_pending_user_can_login(): void
    {
        $user = User::factory()->create([
            'role' => 'peserta',
            'status' => 'pending',
            'password' => 'Password123',
        ]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'Password123',
        ]);

        $response->assertOk()
                 ->assertJsonPath('status', 'pending')
                 ->assertJsonPath(
                     'redirect',
                     route('account.status')
                 );

        $this->assertAuthenticatedAs($user);
    }

    // Test logout
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
                         ->postJson('/logout');

        $response->assertOk();

        $this->assertGuest();
    }
}