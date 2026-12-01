<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeminarCapacityTest extends TestCase
{
    use RefreshDatabase;

    private function createSeminar(int $quota = 1): Seminar
    {
        return Seminar::create([
            'title' => 'Seminar Kapasitas Test',
            'description' => 'Seminar untuk pengujian kapasitas.',
            'speaker' => 'Pembicara Test',
            'event_date' => now()->addDays(3),
            'registration_deadline' => now()->addDays(2),
            'location' => 'Aula Test',
            'price' => 50000,
            'quota' => $quota,
            'status' => 'open',
        ]);
    }

    private function createPeserta(): User
    {
        return User::factory()->create([
            'role' => 'peserta',
            'status' => 'approved',
        ]);
    }

    private function createRegistration(
        User $user,
        Seminar $seminar,
        string $code
    ): Registration {
        return Registration::create([
            'user_id' => $user->id,
            'seminar_id' => $seminar->id,
            'registration_code' => $code,
            'amount_due' => $seminar->price,
        ]);
    }

    public function test_admin_approval_closes_seminar_when_last_quota_is_used(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'approved',
        ]);
        $participant = $this->createPeserta();
        $seminar = $this->createSeminar();
        $registration = $this->createRegistration(
            $participant,
            $seminar,
            'REG-CAPACITY-APPROVAL'
        );

        $this->actingAs($admin)
            ->patchJson("/admin/registrations/{$registration->id}/verify", [
                'status' => 'approved',
            ])
            ->assertOk();

        $this->assertDatabaseHas('seminars', [
            'id' => $seminar->id,
            'status' => 'closed',
        ]);
    }

    public function test_full_seminar_is_closed_and_rejects_new_registration(): void
    {
        $existingParticipant = $this->createPeserta();
        $newParticipant = $this->createPeserta();
        $seminar = $this->createSeminar();
        $existingRegistration = $this->createRegistration(
            $existingParticipant,
            $seminar,
            'REG-CAPACITY-FULL'
        );

        $existingRegistration->forceFill([
            'status' => 'approved',
        ])->save();

        $this->actingAs($newParticipant)
            ->postJson('/peserta/registrations', [
                'seminar_id' => $seminar->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('seminar_id');

        $this->assertDatabaseHas('seminars', [
            'id' => $seminar->id,
            'status' => 'closed',
        ]);

        $this->assertDatabaseCount('registrations', 1);
    }
}
