<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::withTrashed()->firstOrNew(['email' => 'admin@pantry.test']);
        $user->forceFill([
            'name' => 'Pantry Administrator',
            'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'Admin@12345') ?: 'Admin@12345'),
            'role' => Role::Admin,
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'deleted_at' => null,
        ])->save();

        $this->command?->warn('Change these default passwords before deploying.');
    }
}
