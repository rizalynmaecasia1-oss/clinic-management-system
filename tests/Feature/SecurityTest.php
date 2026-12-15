<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function appointmentOf(User $user): Appointment
    {
        return Appointment::forceCreate([
            'user_id' => $user->id, 'reason' => 'Check-up',
            'scheduled_at' => now()->addDay(), 'status' => 'pending',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/appointments')->assertRedirect('/login');
    }

    public function test_weak_password_is_rejected(): void
    {
        $this->post('/register', [
            'name' => 'Test', 'email' => 't@example.com',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');
    }

    public function test_strong_password_registers_a_patient_not_admin(): void
    {
        $this->post('/register', [
            'name' => 'Test', 'email' => 't@example.com', 'role' => 'admin',
            'password' => 'Str0ng!Passw0rd#1', 'password_confirmation' => 'Str0ng!Passw0rd#1',
        ])->assertRedirect(route('appointments.index'));

        $this->assertSame('patient', User::where('email', 't@example.com')->first()->role);
    }

    public function test_idor_view_edit_delete_are_forbidden(): void
    {
        $attacker = User::factory()->create();
        $victim = User::factory()->create();
        $appointment = $this->appointmentOf($victim);

        $this->actingAs($attacker)->get(route('appointments.show', $appointment))->assertForbidden();
        $this->actingAs($attacker)->get(route('appointments.edit', $appointment))->assertForbidden();
        $this->actingAs($attacker)->delete(route('appointments.destroy', $appointment))->assertForbidden();
        $this->assertDatabaseHas('appointments', ['id' => $appointment->id]);
    }

    public function test_patient_cannot_open_admin_area(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_open_admin_area(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }
}
