<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Clinic Admin', 'admin@clinic.test', 'Admin@Clinic2026!', 'admin'],
            ['Patient One', 'patient1@clinic.test', 'Patient@Clinic2026!', 'patient'],
            ['Patient Two', 'patient2@clinic.test', 'Patient@Clinic2026!', 'patient'],
        ];

        foreach ($accounts as [$name, $email, $password, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill(['name' => $name, 'password' => $password, 'role' => $role])->save();
        }

        foreach (['patient1@clinic.test' => 'General check-up', 'patient2@clinic.test' => 'Dental consultation'] as $email => $reason) {
            $user = User::where('email', $email)->first();
            if (! $user->appointments()->exists()) {
                Appointment::forceCreate([
                    'user_id' => $user->id,
                    'reason' => $reason,
                    'scheduled_at' => now()->addDays(3),
                    'status' => 'pending',
                    'notes' => 'Seeded test record.',
                ]);
            }
        }
    }
}
